<?php
// ============================================================
// SHARED UTILITY FUNCTIONS
// ============================================================

require_once __DIR__ . '/config.php';

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function getDashboardStats() {
    $conn = getDBConnection();
    $stats = [];

    // Total products
    $res = $conn->query("SELECT COUNT(*) AS total FROM products WHERE status='active'");
    $stats['total_products'] = $res->fetch_assoc()['total'];

    // Low stock
    $res = $conn->query("SELECT COUNT(*) AS total FROM products WHERE quantity <= min_stock AND status='active'");
    $stats['low_stock'] = $res->fetch_assoc()['total'];

    // Total categories
    $res = $conn->query("SELECT COUNT(*) AS total FROM categories");
    $stats['total_categories'] = $res->fetch_assoc()['total'];

    // Total suppliers
    $res = $conn->query("SELECT COUNT(*) AS total FROM suppliers");
    $stats['total_suppliers'] = $res->fetch_assoc()['total'];

    // Inventory value
    $res = $conn->query("SELECT SUM(price * quantity) AS total_value FROM products WHERE status='active'");
    $stats['inventory_value'] = $res->fetch_assoc()['total_value'] ?? 0;

    // Recent transactions
    $res = $conn->query("
        SELECT st.*, p.name AS product_name, u.name AS user_name
        FROM stock_transactions st
        JOIN products p ON st.product_id = p.id
        LEFT JOIN users u ON st.user_id = u.id
        ORDER BY st.created_at DESC
        LIMIT 8
    ");
    $stats['recent_transactions'] = $res->fetch_all(MYSQLI_ASSOC);

    $conn->close();
    return $stats;
}

function getLowStockProducts() {
    $conn = getDBConnection();
    $res = $conn->query("
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.quantity <= p.min_stock AND p.status='active'
        ORDER BY p.quantity ASC
    ");
    $data = $res->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    return $data;
}
?>
