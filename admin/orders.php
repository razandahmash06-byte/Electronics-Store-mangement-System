<?php
require_once "../includes/db.php";
include "../includes/header.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php"); exit();
}

$success_msg = "";
$edit_order = null;


if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT o.*, u.name as customer FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_order = $stmt->fetch();
}

if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        $success_msg = "Order #$order_id status updated!";
        $edit_order = null;
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: orders.php"); exit();
}

$orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o 
                       JOIN users u ON o.user_id = u.id 
                       ORDER BY o.id DESC")->fetchAll();


$order_items = [];
if (isset($_GET['view_order'])) {
    $order_id = (int)$_GET['view_order'];
    $stmt = $pdo->prepare("SELECT p.name, oi.quantity 
                           FROM order_items oi 
                           JOIN products p ON oi.product_id = p.id 
                           WHERE oi.order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
}
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="<?= $edit_order ? 'col-md-8' : 'col-md-12' ?>">
            <div class="card shadow-sm p-4">
                <h5 class="mb-4">Manage Orders</h5>
                <?php if($success_msg): ?> <div class="alert alert-success"><?= $success_msg ?></div> <?php endif; ?>
                
                <table class="table table-bordered align-middle">
                    <thead class="table-secondary text-center">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['user_name']) ?></td>
                            <td>$<?= number_format($o['total_price'], 2) ?></td>
                            <td>
                                <span class="badge <?= $o['status']=='completed'?'bg-success':($o['status']=='pending'?'bg-warning':'bg-danger') ?>">
                                    <?= strtoupper($o['status']) ?>
                                </span>
                            </td>
                            <td><?= $o['order_date'] ?></td>
                            <td>
                                <a href="?edit=<?= $o['id'] ?>" class="btn btn-sm btn-info text-white">Update</a>
                                <a href="?delete=<?= $o['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">Del</a>
                                <a href="?view_order=<?= $o['id'] ?>" class="btn btn-sm btn-primary">
                                 <i class="fas fa-list"></i> Products
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if($edit_order): ?>
        <div class="col-md-4">
            <div class="card shadow border-info p-3">
                <h5>Update Order #<?= $edit_order['id'] ?></h5>
                <hr>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $edit_order['id'] ?>">
                    <p><strong>Customer:</strong> <?= htmlspecialchars($edit_order['customer']) ?></p>
                    <p><strong>Total Amount:</strong> $<?= $edit_order['total_price'] ?></p>
                    
                    <div class="mb-3">
                        <label class="fw-bold">Order Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" <?= $edit_order['status']=='pending'?'selected':'' ?>>Pending</option>
                            <option value="completed" <?= $edit_order['status']=='completed'?'selected':'' ?>>Completed</option>
                            <option value="cancelled" <?= $edit_order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="update_status" class="btn btn-primary w-100">Save Changes</button>
                    <a href="orders.php" class="btn btn-light w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php if (isset($_GET['view_order'])): ?>
<div class="modal fade show d-block" style="background: rgba(0,0,0,0.6);" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered shadow-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Order Items (#<?= (int)$_GET['view_order'] ?>)</h5>
                <a href="orders.php" class="btn-close btn-close-white text-decoration-none"></a>
            </div>
            <div class="modal-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (count($order_items) > 0): ?>
                        <?php foreach ($order_items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="fw-bold text-dark"><?= htmlspecialchars($item['name']) ?></span>
                                <span class="badge bg-primary rounded-pill px-3">Qty: <?= $item['quantity'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center py-4 text-muted">No products found.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="modal-footer border-0 bg-light">
                <a href="orders.php" class="btn btn-secondary w-100">Close Window</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php include '../includes/footer.php' ?>