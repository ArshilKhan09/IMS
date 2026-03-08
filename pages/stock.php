<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$conn = getDBConnection();

$transactions = $conn->query("
    SELECT st.*, p.name AS product_name, p.sku, u.name AS user_name
    FROM stock_transactions st
    JOIN products p ON st.product_id = p.id
    LEFT JOIN users u ON st.user_id = u.id
    ORDER BY st.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$products = $conn->query("SELECT id, name, sku, quantity FROM products WHERE status='active' ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Transactions — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>Stock Transactions</h3>
                <p>Track all inventory movements</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-primary" onclick="openModal('addTransactionModal')">+ New Transaction</button>
            </div>
        </div>

        <div class="page-body">
            <?php if ($msg): ?>
            <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['text'] ?></div>
            <?php endif; ?>

            <div class="search-bar">
                <div class="search-input-wrap">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search transactions...">
                </div>
            </div>

            <div class="card">
                <div class="table-wrap">
                    <table id="mainTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Note</th>
                                <th>By</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($transactions)): ?>
                            <tr><td colspan="8">
                                <div class="empty-state"><div class="icon">🔄</div><p>No transactions recorded yet.</p></div>
                            </td></tr>
                        <?php else: ?>
                        <?php foreach ($transactions as $i => $t): ?>
                            <tr>
                                <td style="color:var(--text-muted)"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($t['product_name']) ?></strong></td>
                                <td><code style="background:var(--bg2);padding:2px 7px;border-radius:4px;font-size:12px"><?= htmlspecialchars($t['sku']) ?></code></td>
                                <td>
                                    <?php if ($t['type'] === 'stock_in'): ?>
                                        <span class="badge badge-success">📥 Stock In</span>
                                    <?php elseif ($t['type'] === 'stock_out'): ?>
                                        <span class="badge badge-danger">📤 Stock Out</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">🔧 Adjustment</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= $t['quantity'] ?></strong></td>
                                <td style="color:var(--text-muted);font-size:13px"><?= htmlspecialchars($t['note'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($t['user_name'] ?? 'System') ?></td>
                                <td style="font-size:12px;color:var(--text-muted)"><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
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

<!-- Add Transaction Modal -->
<div class="modal-overlay" id="addTransactionModal">
    <div class="modal">
        <div class="modal-header">
            <h3>🔄 New Stock Transaction</h3>
            <button class="modal-close" onclick="closeModal('addTransactionModal')">✕</button>
        </div>
        <form method="POST" action="../php/stock_handler.php">
            <input type="hidden" name="action" value="add_transaction">
            <div class="form-group">
                <label class="form-label">Product *</label>
                <select name="product_id" class="form-control" id="txn_product" onchange="updateStock(this)" required>
                    <option value="">-- Select Product --</option>
                    <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" data-qty="<?= $p['quantity'] ?>">
                        <?= htmlspecialchars($p['name']) ?> (<?= $p['sku'] ?>) — Stock: <?= $p['quantity'] ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div id="current_stock_display" style="display:none; margin-bottom:14px;">
                <div class="alert alert-warning" style="margin:0">
                    📦 Current Stock: <strong id="current_stock_val">0</strong> units
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Transaction Type *</label>
                    <select name="type" class="form-control" required>
                        <option value="stock_in">📥 Stock In (Add)</option>
                        <option value="stock_out">📤 Stock Out (Remove)</option>
                        <option value="adjustment">🔧 Adjustment (Set to)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Quantity *</label>
                    <input type="number" name="quantity" class="form-control" min="1" placeholder="Enter quantity" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Note / Reason</label>
                <textarea name="note" class="form-control" rows="2" placeholder="Optional: reason for this transaction"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addTransactionModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">Record Transaction</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/main.js"></script>
<script>
function updateStock(sel) {
    var opt = sel.options[sel.selectedIndex];
    var qty = opt.getAttribute('data-qty');
    var display = document.getElementById('current_stock_display');
    if (qty !== null && sel.value) {
        document.getElementById('current_stock_val').textContent = qty;
        display.style.display = 'block';
    } else {
        display.style.display = 'none';
    }
}
</script>
</body>
</html>
