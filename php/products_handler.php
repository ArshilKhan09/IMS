<?php
require_once '../includes/config.php';

$action = $_POST['action'] ?? '';
$conn   = getDBConnection();

if ($action === 'add') {
    $name        = trim($_POST['name']);
    $sku         = trim($_POST['sku']);
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];
    $price       = (float)$_POST['price'];
    $cost_price  = (float)$_POST['cost_price'];
    $quantity    = (int)$_POST['quantity'];
    $min_stock   = (int)$_POST['min_stock'];
    $unit        = trim($_POST['unit']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO products (name, sku, category_id, supplier_id, price, cost_price, quantity, min_stock, unit, description) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssiiddiiis', $name, $sku, $category_id, $supplier_id, $price, $cost_price, $quantity, $min_stock, $unit, $description);

    if ($stmt->execute()) {
        $pid = $conn->insert_id;
        // Log initial stock
        if ($quantity > 0) {
            $uid = $_SESSION['user_id'] ?? null;
            $s2 = $conn->prepare("INSERT INTO stock_transactions (product_id, type, quantity, note, user_id) VALUES (?,?,?,?,?)");
            $note = 'Initial stock on product creation';
            $type = 'stock_in';
            $s2->bind_param('isisi', $pid, $type, $quantity, $note, $uid);
            $s2->execute();
        }
        $_SESSION['msg'] = ['type' => 'success', 'text' => 'Product added successfully!'];
    } else {
        $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Error: ' . $conn->error];
    }
    $stmt->close();
}

if ($action === 'edit') {
    $id          = (int)$_POST['id'];
    $name        = trim($_POST['name']);
    $sku         = trim($_POST['sku']);
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];
    $price       = (float)$_POST['price'];
    $cost_price  = (float)$_POST['cost_price'];
    $min_stock   = (int)$_POST['min_stock'];
    $unit        = trim($_POST['unit']);
    $description = trim($_POST['description']);
    $status      = trim($_POST['status']);

    $stmt = $conn->prepare("UPDATE products SET name=?, sku=?, category_id=?, supplier_id=?, price=?, cost_price=?, min_stock=?, unit=?, description=?, status=? WHERE id=?");
    $stmt->bind_param('ssiiddiissi', $name, $sku, $category_id, $supplier_id, $price, $cost_price, $min_stock, $unit, $description, $status, $id);

    if ($stmt->execute()) {
        $_SESSION['msg'] = ['type' => 'success', 'text' => 'Product updated successfully!'];
    } else {
        $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Error: ' . $conn->error];
    }
    $stmt->close();
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $_SESSION['msg'] = ['type' => 'success', 'text' => 'Product deleted successfully!'];
    } else {
        $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Cannot delete product — it has related transactions.'];
    }
    $stmt->close();
}

$conn->close();
header('Location: ../pages/products.php');
exit();
?>
