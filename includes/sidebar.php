<?php
// Determine active page
$current = basename($_SERVER['PHP_SELF'], '.php');
$user = currentUser();
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">📦</div>
        <h2>Inven<span>tory</span><br><small style="font-weight:400;font-size:10px;color:var(--text-muted);">Management System</small></h2>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="dashboard.php" class="nav-item <?= $current === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="products.php" class="nav-item <?= $current === 'products' ? 'active' : '' ?>">
            <span class="nav-icon">📦</span> Products
        </a>
        <a href="stock.php" class="nav-item <?= $current === 'stock' ? 'active' : '' ?>">
            <span class="nav-icon">🔄</span> Stock Transactions
        </a>

        <div class="nav-section-label">Management</div>
        <a href="categories.php" class="nav-item <?= $current === 'categories' ? 'active' : '' ?>">
            <span class="nav-icon">🗂️</span> Categories
        </a>
        <a href="suppliers.php" class="nav-item <?= $current === 'suppliers' ? 'active' : '' ?>">
            <span class="nav-icon">🏭</span> Suppliers
        </a>
        <a href="reports.php" class="nav-item <?= $current === 'reports' ? 'active' : '' ?>">
            <span class="nav-icon">📊</span> Reports
        </a>

        <?php if ($user['role'] === 'admin'): ?>
        <div class="nav-section-label">Admin</div>
        <a href="users.php" class="nav-item <?= $current === 'users' ? 'active' : '' ?>">
            <span class="nav-icon">👥</span> Users
        </a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div>
                <div class="name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="role"><?= ucfirst($user['role']) ?></div>
            </div>
        </div>
        <form method="POST" action="../php/logout.php">
            <button type="submit" class="logout-btn">🚪 Logout</button>
        </form>
    </div>
</aside>
