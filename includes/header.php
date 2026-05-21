<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = "/web/"; 
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    :root {
        --primary-color: #5c7c8a;
        --dark-color: #2c3e50;
        --admin-color: #e67e22;
        --danger-color: #e74c3c;
    }
    
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

    .custom-nav {
        background: #ffffff;
        padding: 12px 0;
        box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }
    
    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .nav-logo {
        font-size: 22px;
        font-weight: 800;
        color: var(--dark-color);
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .nav-logo span { color: var(--primary-color); }
    
    .nav-links { display: flex; align-items: center; gap: 20px; }
    
    .nav-links a {
        text-decoration: none;
        color: #555;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
    }
    
    .nav-links a:hover { color: var(--primary-color); }
    
    /* Special button for Registration */
    .nav-btn-reg {
        background: var(--primary-color);
        color: white !important;
        padding: 8px 18px;
        border-radius: 6px;
    }
    
    .nav-btn-reg:hover { background: #4a646f !important; }

  
    .admin-tag {
        color: var(--admin-color) !important;
        border: 1.5px solid var(--admin-color);
        padding: 4px 10px;
        border-radius: 5px;
        text-transform: uppercase;
        font-size: 12px;
    }

    .logout-link { color: var(--danger-color) !important; }
    
    .user-welcome {
        font-size: 13px;
        color: #888;
        border-left: 1px solid #ddd;
        padding-left: 15px;
        margin-left: 5px;
    }
</style>

<nav class="custom-nav">
    <div class="nav-container">
        <a href="<?= $base_url ?>index.php" class="nav-logo">ELECTRO<span>STORE</span></a>
      
        <div class="nav-links">
            <a href="<?= $base_url ?>index.php">Home</a>
           

            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="<?= $base_url ?>login.php">Login</a>
               
            <?php else: ?>
                <?php if($_SESSION['user_type'] === 'user'): ?>
                    <a href="<?= $base_url ?>cart.php">My Cart</a>
                    <a href="<?= $base_url ?>user_orders.php">My Orders</a>
                <?php elseif($_SESSION['user_type'] === 'admin'): ?>
                    <a href="<?= $base_url ?>admin/dashboard.php" class="admin-tag">Admin Panel</a>
                    <a href="<?= $base_url ?>admin/products.php">Products</a>
                    <a href="<?= $base_url ?>admin/categories.php">Categories</a>
                    <a href="<?= $base_url ?>admin/users.php">Users</a>
                    <a href="<?= $base_url ?>admin/orders.php">Orders</a>
                <?php endif; ?>

                <a href="<?= $base_url ?>profile.php">Profile</a>
                <a href="<?= $base_url ?>logout.php" class="logout-link">Logout</a>
                
                <span class="user-welcome">
                    Hello, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                </span>
            <?php endif; ?>
        </div>
    </div>
</nav>