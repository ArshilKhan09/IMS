<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();

$stats = getDashboardStats();
$lowStock = getLowStockProducts();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Inventory System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-title">
                <h3>Dashboard</h3>
                <p>Welcome back, <?= htmlspecialchars($user['name']) ?>!</p>
            </div>
            <div class="topbar-actions">
                <a href="products.php?action=add" class="btn btn-primary btn-sm">+ Add Product</a>
            </div>
        </div>

        <div class="page-body">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon-box icon-blue">📦</div>
                    <div class="value"><?= $stats['total_products'] ?></div>
                    <div class="label">Total Products</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-green">💰</div>
                    <div class="value" style="font-size:20px;">
                        ₹<?= number_format($stats['inventory_value'], 0) ?>
                    </div>
                    <div class="label">Inventory Value</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-purple">🗂️</div>
                    <div class="value"><?= $stats['total_categories'] ?></div>
                    <div class="label">Categories</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-orange">🏭</div>
                    <div class="value"><?= $stats['total_suppliers'] ?></div>
                    <div class="label">Suppliers</div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-red">⚠️</div>
                    <div class="value" style="color:var(--danger)"><?= $stats['low_stock'] ?></div>
                    <div class="label">Low Stock Alerts</div>
                </div>
            </div>

            <div class="grid-2">
                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-header">
                        <h4>🔄 Recent Transactions</h4>
                        <a href="stock.php" class="btn btn-outline btn-sm">View All</a>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Qty</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($stats['recent_transactions'])): ?>
                                <tr><td colspan="4">
                                    <div class="empty-state"><div class="icon">📭</div><p>No transactions yet</p></div>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($stats['recent_transactions'] as $t): ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['product_name']) ?></td>
                                    <td>
                                        <?php if ($t['type'] === 'stock_in'): ?>
                                            <span class="badge badge-success">Stock In</span>
                                        <?php elseif ($t['type'] === 'stock_out'): ?>
                                            <span class="badge badge-danger">Stock Out</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Adjustment</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $t['quantity'] ?></td>
                                    <td style="font-size:12px;color:var(--text-muted)">
                                        <?= date('d M, H:i', strtotime($t['created_at'])) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Low Stock -->
                <div class="card">
                    <div class="card-header">
                        <h4>⚠️ Low Stock Alerts</h4>
                        <a href="products.php" class="btn btn-outline btn-sm">View All</a>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Stock</th>
                                    <th>Min</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($lowStock)): ?>
                                <tr><td colspan="4">
                                    <div class="empty-state"><div class="icon">✅</div><p>All stock levels are healthy!</p></div>
                                </td></tr>
                            <?php else: ?>
                                <?php foreach ($lowStock as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['name']) ?></td>
                                    <td class="stock-low"><?= $p['quantity'] ?></td>
                                    <td><?= $p['min_stock'] ?></td>
                                    <td>
                                        <?php if ($p['quantity'] == 0): ?>
                                            <span class="badge badge-danger">Out of Stock</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Low Stock</span>
                                        <?php endif; ?>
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
</div>
<script src="../js/main.js"></script>
</body>
</html>
