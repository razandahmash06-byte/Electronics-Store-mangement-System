<?php

require_once "includes/db.php"; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
  
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.price 
                           FROM cart c 
                           JOIN products p ON c.product_id = p.id 
                           WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();

   
    if (empty($cart_items)) {
        header("Location: cart.php?error=empty");
        exit();
    }

    
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

   
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status, order_date) VALUES (?, ?, 'pending', NOW())");
    $stmt->execute([$user_id, $total_amount]);
    
   
    $order_id = $pdo->lastInsertId();

  
    $ins = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    
    foreach ($cart_items as $item) {
        $ins->execute([
            $order_id, 
            $item['product_id'], 
            $item['quantity'], 
            $item['price'] 
        ]);
    }

   
    $del = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $del->execute([$user_id]);

   
    $_SESSION['cart'] = [];

   
    $pdo->commit();

  
    header("Location: user_orders.php?success=1&order_id=" . $order_id);
    exit();

} catch (Exception $e) {
 
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("خطأ في معالجة الطلب: " . $e->getMessage());
}
?>