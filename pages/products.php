<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$conn = getDBConnection();

// Fetch products
$products = $conn->query("
    SELECT p.*, c.name AS category_name, s.name AS supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Fetch for dropdowns
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$suppliers  = $conn->query("SELECT * FROM suppliers ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>Products</h3>
                <p>Manage your product catalog</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-primary" onclick="openModal('addProductModal')">+ Add Product</button>
            </div>
        </div>

        <div class="page-body">
            <?php if ($msg): ?>
            <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
            <?php endif; ?>

            <div class="search-bar">
                <div class="search-input-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search products...">
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table id="mainTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Supplier</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="10">
                                <div class="empty-state"><div class="icon">📦</div><p>No products yet. Add your first product!</p></div>
                            </td></tr>
                        <?php else: ?>
                        <?php foreach ($products as $i => $p): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                <td><code style="background:var(--bg2);padding:2px 7px;border-radius:4px;font-size:12px"><?= htmlspecialchars($p['sku']) ?></code></td>
                                <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
                                <td>₹<?= number_format($p['price'], 2) ?></td>
                                <td>
                                    <span data-stock="<?= $p['quantity'] ?>" data-min="<?= $p['min_stock'] ?>">
                                        <?= $p['quantity'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($p['unit']) ?></td>
                                <td>
                                    <?php if ($p['status'] === 'active'): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-outline btn-sm btn-icon"
                                        onclick='editProduct(<?= json_encode($p) ?>)' title="Edit">✏️</button>
                                    <form method="POST" action="../php/products_handler.php" style="display:inline"
                                        onsubmit="return confirmDelete('Delete product: <?= htmlspecialchars($p['name'], ENT_QUOTES) ?>?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Delete">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal-overlay" id="addProductModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New Product</h3>
            <button class="modal-close" onclick="closeModal('addProductModal')">✕</button>
        </div>
        <form method="POST" action="../php/products_handler.php">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Dell Laptop" required>
                </div>
                <div class="form-group">
                    <label class="form-label">SKU *</label>
                    <input type="text" name="sku" class="form-control" placeholder="e.g. ELEC-001" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Select Supplier --</option>
                        <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Selling Price (₹) *</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cost Price (₹) *</label>
                    <input type="number" name="cost_price" class="form-control" step="0.01" min="0" required>
                </div>
            </div>
            <div class="form-row-3">
                <div class="form-group">
                    <label class="form-label">Initial Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="0" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Min. Stock Alert</label>
                    <input type="number" name="min_stock" class="form-control" value="5" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" class="form-control" value="pcs" placeholder="pcs, kg, box...">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Optional product description"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal-overlay" id="editProductModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Product</h3>
            <button class="modal-close" onclick="closeModal('editProductModal')">✕</button>
        </div>
        <form method="POST" action="../php/products_handler.php" id="editProductForm">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">SKU *</label>
                    <input type="text" name="sku" id="edit_sku" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="edit_category_id" class="form-control">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" id="edit_supplier_id" class="form-control">
                        <option value="">-- Select Supplier --</option>
                        <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Selling Price (₹) *</label>
                    <input type="number" name="price" id="edit_price" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Cost Price (₹) *</label>
                    <input type="number" name="cost_price" id="edit_cost_price" class="form-control" step="0.01" min="0" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Min. Stock Alert</label>
                    <input type="number" name="min_stock" id="edit_min_stock" class="form-control" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Unit</label>
                    <input type="text" name="unit" id="edit_unit" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="edit_status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
function editProduct(p) {
    document.getElementById('edit_id').value          = p.id;
    document.getElementById('edit_name').value        = p.name;
    document.getElementById('edit_sku').value         = p.sku;
    document.getElementById('edit_category_id').value = p.category_id;
    document.getElementById('edit_supplier_id').value = p.supplier_id;
    document.getElementById('edit_price').value       = p.price;
    document.getElementById('edit_cost_price').value  = p.cost_price;
    document.getElementById('edit_min_stock').value   = p.min_stock;
    document.getElementById('edit_unit').value        = p.unit;
    document.getElementById('edit_status').value      = p.status;
    document.getElementById('edit_description').value = p.description;
    openModal('editProductModal');
}
</script>
</body>
</html>
