<?php
require_once "../includes/db.php";
include "../includes/header.php";


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn() ?? 0;


$recent_orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o 
                              JOIN users u ON o.user_id = u.id 
                              ORDER BY o.id DESC LIMIT 5")->fetchAll();
?>

<div class="container-fluid mt-4">
    <h3 class="mb-4 text-center">Admin Dashboard</h3>
    
    <div class="row text-center mb-5">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm p-3">
                <h5>Users</h5>
                <h3><?= $total_users ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm p-3">
                <h5>Products</h5>
                <h3><?= $total_products ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm p-3">
                <h5>Orders</h5>
                <h3><?= $total_orders ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark text-white shadow-sm p-3">
                <h5>Total Sales</h5>
                <h3>$<?= number_format($total_sales, 2) ?></h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm p-4">
                <h5 class="mb-3">Recent Orders</h5>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $o): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td><?= htmlspecialchars($o['user_name']) ?></td>
                            <td><?= $o['order_date'] ?></td>
                            <td>$<?= number_format($o['total_price'], 2) ?></td>
                            <td><span class="badge bg-info"><?= $o['status'] ?></span></td>
                            <td><a href="orders.php?view=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark">Manage</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>