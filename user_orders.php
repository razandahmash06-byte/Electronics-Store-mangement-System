<?php
require_once "includes/db.php";
include "includes/header.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";


if (isset($_POST['place_order']) && !empty($_SESSION['cart'])) {
    $total_price = $_POST['total_amount'];

 
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status, order_date) VALUES (?, ?, 'pending', NOW())");
    $stmt->execute([$user_id, $total_price]);
    $order_id = $pdo->lastInsertId();

    $_SESSION['cart'] = [];
    $success_msg = "Order #$order_id placed successfully! Admin will review it soon.";
}


$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$my_orders = $stmt->fetchAll();
?>

<div class="container mt-5">
    <?php if($success_msg): ?>
        <div class="alert alert-success text-center"><?= $success_msg ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if (!empty($_SESSION['cart']) && !isset($_POST['place_order'])): ?>
        <div class="col-md-12 mb-5">
            <div class="card border-primary shadow-sm p-4 text-center">
                <h4>Complete Your Purchase</h4>
                <p>Ready to confirm your order? Please click the button below.</p>
                <form method="POST">
                    <?php 
                        $calc_total = 0;
                        $ids = implode(',', array_keys($_SESSION['cart']));
                        $items = $pdo->query("SELECT price, id FROM products WHERE id IN ($ids)")->fetchAll();
                        foreach($items as $item) { $calc_total += ($item['price'] * $_SESSION['cart'][$item['id']]); }
                    ?>
                    <input type="hidden" name="total_amount" value="<?= $calc_total ?>">
                    <button type="submit" name="place_order" class="btn btn-success btn-lg px-5">Confirm & Place Order</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-md-12">
            <h4 class="mb-4">Order History</h4>
            <div class="card shadow-sm p-3">
                <?php if(count($my_orders) > 0): ?>
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($my_orders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= date('M d, Y - H:i', strtotime($order['order_date'])) ?></td>
                            <td class="text-primary fw-bold">$<?= number_format($order['total_price'], 2) ?></td>
                            <td>
                                <?php 
                                    $status = $order['status'];
                                    $badge_class = ($status == 'completed') ? 'bg-success' : (($status == 'pending') ? 'bg-warning text-dark' : 'bg-danger');
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= strtoupper($status) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="text-center text-muted py-4">You haven't placed any orders yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>