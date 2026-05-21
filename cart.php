<?php
require_once "includes/db.php";
include "includes/header.php";


if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];


if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
 
    $check = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
    $check->execute([$user_id, $product_id]);
    
    if ($check->rowCount() > 0) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    header("Location: cart.php");
    exit();
}

if (isset($_GET['clear'])) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: cart.php");
    exit();
}


$stmt = $pdo->prepare("SELECT p.*, c.quantity as cart_qty FROM cart c 
                       JOIN products p ON c.product_id = p.id 
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_products = $stmt->fetchAll();
$total_price = 0;
?>

<div class="container mt-5">
    <h3 class="mb-4 text-secondary"><i class="bi bi-cart3"></i> Shopping Cart</h3>

    <?php if (empty($cart_products)): ?>
        <div class="card p-5 text-center shadow-sm border-0">
            <h4 class="text-muted">Your cart is currently empty</h4>
            <div class="mt-3">
                <a href="index.php" class="btn btn-primary px-4">Start Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm border-0 p-3">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>PRODUCT</th>
                                <th>PRICE</th>
                                <th>QTY</th>
                                <th>SUBTOTAL</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
          <?php foreach ($cart_products as $p): 
   
    $qty = $p['cart_qty']; 
    $subtotal = $p['price'] * $qty;
    $total_price += $subtotal;
?>
<tr>
    <td>
        <img src="uploads/products/<?= $p['image'] ?>" width="50" class="me-2">
        <?= htmlspecialchars($p['name']) ?>
    </td>
    <td>$<?= number_format($p['price'], 2) ?></td>
    
    <td>
        <span class="badge bg-light text-dark border p-2"><?= $qty ?></span>
    </td>
    
    <td class="fw-bold text-primary">$<?= number_format($subtotal, 2) ?></td>
    <td>
        <a href="cart.php?remove=<?= $p['id'] ?>" class="text-danger"><i class="fas fa-trash"></i></a>
    </td>
</tr>
<?php endforeach; ?>
                        
                        </tbody>
                    </table>
                    <div class="text-start mt-2">
                        <a href="?clear=1" class="btn btn-link text-danger btn-sm text-decoration-none">Clear All Items</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-4 bg-white">
                    <h5 class="fw-bold mb-4">Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Items Total</span>
                        <span>$<?= number_format($total_price, 2) ?></span>
                    </div>
                    <hr>
                    
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn btn-success w-100 py-2 fw-bold shadow-sm" 
                           onclick="return confirm('Do you want to confirm this order?')">
                           PROCEED TO CHECKOUT
                        </a>
                    <?php else: ?>
                        <div class="alert alert-warning border-0 small shadow-sm">
                            <i class="bi bi-info-circle me-1"></i> Please <a href="login.php" class="fw-bold">Login</a> to checkout.
                        </div>
                    <?php endif; ?>
                    
                    <a href="index.php" class="btn btn-outline-secondary w-100 mt-3 border-0">Back to Store</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include "includes/footer.php"; ?>