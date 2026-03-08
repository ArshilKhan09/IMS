<?php
session_start();
require_once '../includes/config.php';

$conn = getDBConnection();
$action = $_POST['action'] ?? '';

if ($action === 'add_transaction') {
    $product_id = (int)$_POST['product_id'];
    $type       = $_POST['type'];
    $quantity   = (int)$_POST['quantity'];
    $note       = trim($_POST['note'] ?? '');
    $user_id    = $_SESSION['user_id'] ?? null;

    if ($quantity <= 0) {
        $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Quantity must be greater than 0.'];
        header('Location: ../pages/stock.php'); exit();
    }

    // Get current stock
    $res = $conn->query("SELECT quantity FROM products WHERE id = $product_id");
    $product = $res->fetch_assoc();

    if (!$product) {
        $_SESSION['msg'] = ['type' => 'danger', 'text' => 'Product not found.'];
        header('Location: ../pages/stock.php'); exit();
    }

    $current_qty = $product['quantity'];
    $new_qty = $current_qty;

    if ($type === 'stock_in') {
        $new_qty = $current_qty + $quantity;
    } elseif ($type === 'stock_out') {
        if ($quantity > $current_qty) {
            $_SESSION['msg'] = ['type' => 'danger', 'text' => "Insufficient stock! Only $current_qty units available."];
            header('Location: ../pages/stock.php'); exit();
        }
        $new_qty = $current_qty - $quantity;
    } elseif ($type === 'adjustment') {
        $new_qty = $quantity; // Set directly
    }

    // Insert transaction
    $stmt = $conn->prepare("INSERT INTO stock_transactions (product_id, type, quantity, note, user_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param('isisi', $product_id, $type, $quantity, $note, $user_id);
    $stmt->execute();
    $stmt->close();

    // Update product quantity
    $stmt2 = $conn->prepare("UPDATE products SET quantity = ? WHERE id = ?");
    $stmt2->bind_param('ii', $new_qty, $product_id);
    $stmt2->execute();
    $stmt2->close();

    $_SESSION['msg'] = ['type' => 'success', 'text' => 'Stock transaction recorded successfully!'];
}

$conn->close();
header('Location: ../pages/stock.php');
exit();
?>
