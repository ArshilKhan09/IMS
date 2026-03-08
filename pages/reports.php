<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$conn = getDBConnection();

// Inventory summary by category
$by_cat = $conn->query("
    SELECT c.name AS category, COUNT(p.id) AS products, SUM(p.quantity) AS total_qty,
           SUM(p.price * p.quantity) AS total_value
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id AND p.status='active'
    GROUP BY c.id, c.name ORDER BY total_value DESC
")->fetch_all(MYSQLI_ASSOC);

// Top products by value
$top_products = $conn->query("
    SELECT name, sku, quantity, price, (price * quantity) AS total_value
    FROM products WHERE status='active'
    ORDER BY total_value DESC LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

// Low stock products
$low_stock = $conn->query("
    SELECT p.name, p.sku, p.quantity, p.min_stock, c.name AS category
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.quantity <= p.min_stock AND p.status='active'
    ORDER BY p.quantity ASC
")->fetch_all(MYSQLI_ASSOC);

// Overall totals
$totals = $conn->query("
    SELECT COUNT(*) AS total_products,
           SUM(quantity) AS total_units,
           SUM(price * quantity) AS total_value,
           SUM(cost_price * quantity) AS total_cost
    FROM products WHERE status='active'
")->fetch_assoc();

// Transactions last 30 days
$txn_summary = $conn->query("
    SELECT type, COUNT(*) AS count, SUM(quantity) AS total_qty
    FROM stock_transactions
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY type
")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$profit = ($totals['total_value'] ?? 0) - ($totals['total_cost'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">
                <h3>Reports & Analytics</h3>
                <p>Overview of your inventory data</p>
            </div>
            <div class="topbar-actions">
                <button class="btn btn-outline btn-sm" onclick="window.print()">🖨️ Print Report</button>
            </div>
        </div>

        <div class="page-body">
            <!-- Summary Stats -->
            <div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
                <div class="stat-card">
                    <div class="icon-box icon-blue">📦</div>
                    <div class="value"><?= $totals['total_products'] ?? 0 ?></div>
                    <div class="label">Active Products</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-purple">🔢</div>
                    <div class="value"><?= number_format($totals['total_units'] ?? 0) ?></div>
                    <div class="label">Total Units</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-green">💰</div>
                    <div class="value" style="font-size:18px">₹<?= number_format($totals['total_value'] ?? 0) ?></div>
                    <div class="label">Inventory Value (MRP)</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-orange">📈</div>
                    <div class="value" style="font-size:18px;color:var(--success)">₹<?= number_format($profit) ?></div>
                    <div class="label">Potential Profit</div>
                </div>
            </div>

            <!-- Transactions 30 days -->
            <?php if (!empty($txn_summary)): ?>
            <div class="card" style="margin-bottom:20px">
                <div class="card-header"><h4>📊 Transactions (Last 30 Days)</h4></div>
                <div class="card-body">
                    <div style="display:flex;gap:20px;flex-wrap:wrap">
                    <?php foreach ($txn_summary as $t): ?>
                        <div style="background:var(--bg2);border:1px solid var(--border);border-radius:10px;padding:16px 24px;text-align:center">
                            <div style="font-size:24px;font-weight:800;font-family:'Syne',sans-serif"><?= $t['count'] ?></div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">
                                <?= ucwords(str_replace('_', ' ', $t['type'])) ?> transactions
                            </div>
                            <div style="font-size:13px;margin-top:6px">
                                <strong><?= $t['total_qty'] ?></strong> units
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="grid-2" style="margin-bottom:20px">
                <!-- By Category -->
                <div class="card">
                    <div class="card-header"><h4>🗂️ Inventory by Category</h4></div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Products</th>
                                    <th>Units</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($by_cat as $c): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($c['category']) ?></strong></td>
                                    <td><?= $c['products'] ?></td>
                                    <td><?= number_format($c['total_qty'] ?? 0) ?></td>
                                    <td>₹<?= number_format($c['total_value'] ?? 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Low Stock -->
                <div class="card">
                    <div class="card-header"><h4>⚠️ Low Stock Report</h4></div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Min</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($low_stock)): ?>
                                <tr><td colspan="4">
                                    <div class="empty-state"><div class="icon">✅</div><p>All stock levels healthy!</p></div>
                                </td></tr>
                            <?php else: ?>
                            <?php foreach ($low_stock as $p): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                    <td><?= htmlspecialchars($p['category'] ?? '—') ?></td>
                                    <td class="stock-low"><?= $p['quantity'] ?></td>
                                    <td><?= $p['min_stock'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="card">
                <div class="card-header"><h4>🏆 Top 10 Products by Inventory Value</h4></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total Value</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($top_products as $i => $p): ?>
                            <tr>
                                <td>
                                    <?php if ($i === 0): ?>🥇
                                    <?php elseif ($i === 1): ?>🥈
                                    <?php elseif ($i === 2): ?>🥉
                                    <?php else: ?> <?= $i + 1 ?>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                <td><code style="background:var(--bg2);padding:2px 7px;border-radius:4px;font-size:12px"><?= htmlspecialchars($p['sku']) ?></code></td>
                                <td>₹<?= number_format($p['price'], 2) ?></td>
                                <td><?= $p['quantity'] ?></td>
                                <td><strong style="color:var(--success)">₹<?= number_format($p['total_value'], 2) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="../js/main.js"></script>
</body>
</html>
