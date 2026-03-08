<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$conn = getDBConnection();
$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name    = trim($_POST['name']);
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $stmt = $conn->prepare("INSERT INTO suppliers (name, email, phone, address) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $phone, $address);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Supplier added successfully!']
            : ['type' => 'danger',  'text' => 'Error: ' . $conn->error];
        $stmt->close();
    }

    if ($action === 'edit') {
        $id      = (int)$_POST['id'];
        $name    = trim($_POST['name']);
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param('ssssi', $name, $email, $phone, $address, $id);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Supplier updated!']
            : ['type' => 'danger',  'text' => 'Error: ' . $conn->error];
        $stmt->close();
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
        $stmt->bind_param('i', $id);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Supplier deleted!']
            : ['type' => 'danger',  'text' => 'Cannot delete — products are linked to this supplier.'];
        $stmt->close();
    }
}

$suppliers = $conn->query("
    SELECT s.*, COUNT(p.id) AS product_count
    FROM suppliers s
    LEFT JOIN products p ON s.id = p.supplier_id
    GROUP BY s.id ORDER BY s.name
")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>Suppliers</h3>
                <p>Manage your supplier information</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-primary" onclick="openModal('addSupModal')">+ Add Supplier</button>
            </div>
        </div>

        <div class="page-body">
            <?php if ($msg): ?>
            <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
            <?php endif; ?>

            <div class="search-bar">
                <div class="search-input-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search suppliers...">
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table id="mainTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Supplier Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($suppliers)): ?>
                            <tr><td colspan="7">
                                <div class="empty-state"><div class="icon">🏭</div><p>No suppliers yet.</p></div>
                            </td></tr>
                        <?php else: ?>
                        <?php foreach ($suppliers as $i => $s): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                <td style="font-size:13px"><?= htmlspecialchars($s['email'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($s['phone'] ?? '—') ?></td>
                                <td style="color:var(--text-muted);font-size:13px;max-width:180px"><?= htmlspecialchars($s['address'] ?? '—') ?></td>
                                <td><span class="badge badge-info"><?= $s['product_count'] ?> products</span></td>
                                <td>
                                    <button class="btn btn-outline btn-sm btn-icon"
                                        onclick='editSup(<?= json_encode($s) ?>)' title="Edit">✏️</button>
                                    <form method="POST" style="display:inline"
                                        onsubmit="return confirmDelete('Delete supplier: <?= htmlspecialchars($s['name'], ENT_QUOTES) ?>?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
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

<!-- Add Supplier Modal -->
<div class="modal-overlay" id="addSupModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add Supplier</h3>
            <button class="modal-close" onclick="closeModal('addSupModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Supplier Name *</label>
                <input type="text" name="name" class="form-control" placeholder="Company name" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contact@supplier.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91-9876543210">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Full address"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addSupModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Supplier Modal -->
<div class="modal-overlay" id="editSupModal">
    <div class="modal">
        <div class="modal-header">
            <h3>✏️ Edit Supplier</h3>
            <button class="modal-close" onclick="closeModal('editSupModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="esup_id">
            <div class="form-group">
                <label class="form-label">Supplier Name *</label>
                <input type="text" name="name" id="esup_name" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="esup_email" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="esup_phone" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" id="esup_address" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('editSupModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
function editSup(s) {
    document.getElementById('esup_id').value      = s.id;
    document.getElementById('esup_name').value    = s.name;
    document.getElementById('esup_email').value   = s.email || '';
    document.getElementById('esup_phone').value   = s.phone || '';
    document.getElementById('esup_address').value = s.address || '';
    openModal('editSupModal');
}
</script>
</body>
</html>
