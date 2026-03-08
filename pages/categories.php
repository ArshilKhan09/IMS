<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$conn = getDBConnection();
$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name']);
        $desc = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?,?)");
        $stmt->bind_param('ss', $name, $desc);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Category added successfully!']
            : ['type' => 'danger',  'text' => 'Error: ' . $conn->error];
        $stmt->close();
    }

    if ($action === 'edit') {
        $id   = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $desc = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
        $stmt->bind_param('ssi', $name, $desc, $id);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Category updated!']
            : ['type' => 'danger',  'text' => 'Error: ' . $conn->error];
        $stmt->close();
    }

    if ($action === 'delete') {
        $id   = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param('i', $id);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Category deleted!']
            : ['type' => 'danger',  'text' => 'Cannot delete — products are linked to this category.'];
        $stmt->close();
    }
}

$categories = $conn->query("
    SELECT c.*, COUNT(p.id) AS product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id ORDER BY c.name
")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>Categories</h3>
                <p>Organize your product categories</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-primary" onclick="openModal('addCatModal')">+ Add Category</button>
            </div>
        </div>

        <div class="page-body">
            <?php if ($msg): ?>
            <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
            <?php endif; ?>

            <div class="search-bar">
                <div class="search-input-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search categories...">
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table id="mainTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Products</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($categories)): ?>
                            <tr><td colspan="6">
                                <div class="empty-state"><div class="icon">🗂️</div><p>No categories yet.</p></div>
                            </td></tr>
                        <?php else: ?>
                        <?php foreach ($categories as $i => $c): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                                <td style="color:var(--text-muted);font-size:13px"><?= htmlspecialchars($c['description'] ?? '—') ?></td>
                                <td><span class="badge badge-info"><?= $c['product_count'] ?> products</span></td>
                                <td style="font-size:12px;color:var(--text-muted)"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-outline btn-sm btn-icon"
                                        onclick='editCat(<?= json_encode($c) ?>)' title="Edit">✏️</button>
                                    <form method="POST" style="display:inline"
                                        onsubmit="return confirmDelete('Delete category: <?= htmlspecialchars($c['name'], ENT_QUOTES) ?>?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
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

<!-- Add Category Modal -->
<div class="modal-overlay" id="addCatModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add Category</h3>
            <button class="modal-close" onclick="closeModal('addCatModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Category Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Electronics" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Optional description"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addCatModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal-overlay" id="editCatModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Category</h3>
            <button class="modal-close" onclick="closeModal('editCatModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="ecat_id">
            <div class="form-group">
                <label class="form-label">Category Name *</label>
                <input type="text" name="name" id="ecat_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" id="ecat_desc" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editCatModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
function editCat(c) {
    document.getElementById('ecat_id').value   = c.id;
    document.getElementById('ecat_name').value = c.name;
    document.getElementById('ecat_desc').value = c.description || '';
    openModal('editCatModal');
}
</script>
</body>
</html>
