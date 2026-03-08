<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$conn = getDBConnection();
$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name     = trim($_POST['name']);
        $email    = trim($_POST['email']);
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $role     = $_POST['role'];

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $password, $role);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'User added successfully!']
            : ['type' => 'danger',  'text' => 'Error: Email may already exist.'];
        $stmt->close();
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($id === $_SESSION['user_id']) {
            $msg = ['type' => 'danger', 'text' => 'You cannot delete your own account!'];
        } else {
            $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
            $stmt->bind_param('i', $id);
            $msg = $stmt->execute()
                ? ['type' => 'success', 'text' => 'User deleted!']
                : ['type' => 'danger',  'text' => 'Error deleting user.'];
            $stmt->close();
        }
    }

    if ($action === 'reset_password') {
        $id       = (int)$_POST['id'];
        $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param('si', $password, $id);
        $msg = $stmt->execute()
            ? ['type' => 'success', 'text' => 'Password updated successfully!']
            : ['type' => 'danger',  'text' => 'Error updating password.'];
        $stmt->close();
    }
}

$users = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>User Management</h3>
                <p>Admin: manage system users</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-primary" onclick="openModal('addUserModal')">+ Add User</button>
            </div>
        </div>

        <div class="page-body">
            <?php if ($msg): ?>
            <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $i => $u): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px">
                                        <div class="user-avatar" style="width:30px;height:30px;font-size:12px">
                                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                        </div>
                                        <strong><?= htmlspecialchars($u['name']) ?>
                                        <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                            <span style="font-size:11px;color:var(--accent)">(You)</span>
                                        <?php endif; ?>
                                        </strong>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge badge-purple">Admin</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Staff</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:12px;color:var(--text-muted)"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-outline btn-sm"
                                        onclick="openResetModal(<?= $u['id'] ?>, '<?= htmlspecialchars($u['name'], ENT_QUOTES) ?>')">
                                        🔑 Reset Pwd
                                    </button>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" style="display:inline"
                                        onsubmit="return confirmDelete('Delete user: <?= htmlspecialchars($u['name'], ENT_QUOTES) ?>?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm btn-icon">🗑️</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal-overlay" id="addUserModal">
    <div class="modal">
        <div class="modal-header">
            <h3>➕ Add New User</h3>
            <button class="modal-close" onclick="closeModal('addUserModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" minlength="6" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role *</label>
                    <select name="role" class="form-control">
                        <option value="staff">Staff</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addUserModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Add User</button>
            </div>
        </form>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal-overlay" id="resetPwdModal">
    <div class="modal">
        <div class="modal-header">
            <h3>🔑 Reset Password</h3>
            <button class="modal-close" onclick="closeModal('resetPwdModal')">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="id" id="reset_uid">
            <p style="margin-bottom:16px;font-size:14px;color:var(--text-muted)">
                Resetting password for: <strong id="reset_name" style="color:var(--text)"></strong>
            </p>
            <div class="form-group">
                <label class="form-label">New Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Min 6 characters" minlength="6" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('resetPwdModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
function openResetModal(id, name) {
    document.getElementById('reset_uid').value  = id;
    document.getElementById('reset_name').textContent = name;
    openModal('resetPwdModal');
}
</script>
</body>
</html>
