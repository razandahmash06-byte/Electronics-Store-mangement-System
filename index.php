<?php
require_once "includes/db.php";
include "includes/header.php";


$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$category_filter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($category_filter > 0) {
    $stmt = $pdo->prepare("SELECT p.*, c.category_name as cat_name FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           WHERE p.status = 1 AND p.category_id = ? 
                           ORDER BY p.id DESC");
    $stmt->execute([$category_filter]);
} else {
    $stmt = $pdo->query("SELECT p.*, c.category_name as cat_name FROM products p 
                        JOIN categories c ON p.category_id = c.id 
                        WHERE p.status = 1 
                        ORDER BY p.id DESC");
}
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ElectroStore - Home</title>
    <style>
        .product-card {
            border: none;
            transition: transform 0.3s;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        .product-card:hover { transform: translateY(-10px); }
        .product-img { height: 200px; object-fit: cover; }
        .cat-link {
            padding: 8px 20px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid #5c7c8a;
            color: #5c7c8a;
            text-decoration: none;
            margin: 5px;
            display: inline-block;
            transition: 0.3s;
        }
        .cat-link.active, .cat-link:hover {
            background: #5c7c8a; color: #fff;
        }
        .price-text { color: #2c3e50; font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body style="background-color: #f8f9fa;">

<div class="container mt-4">
    <div class="text-center mb-5">
        <h2 class="mb-4">Our Tech Collection</h2>
        <a href="index.php" class="cat-link <?= $category_filter == 0 ? 'active' : '' ?>">All Categories</a>
        <?php foreach($categories as $cat): ?>
            <a href="index.php?cat=<?= $cat['id'] ?>" 
               class="cat-link <?= $category_filter == $cat['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $p): ?>
            <div class="col-md-3">
                <div class="card product-card h-100">
                    <img src="uploads/products/<?= $p['image'] ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                    <div class="card-body">
                        <small class="text-muted"><?= htmlspecialchars($p['cat_name']) ?></small>
                        <h5 class="card-title my-2"><?= htmlspecialchars($p['name']) ?></h5>
                        <p class="price-text mb-3">$<?= number_format($p['price'], 2) ?></p>
                        
                        <div class="d-grid gap-2">
                          
                            
                            <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'user'): ?>
                               <a href="cart.php?add=<?= $p['id'] ?>" class="btn btn-primary">Add to Cart</a>
                            <?php elseif(!isset($_SESSION['user_id'])): ?>
                                <a href="login.php" class="btn btn-light btn-sm text-muted">Login to Buy</a>
                            <?php endif; ?>
                            
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">
                <h5 class="text-muted">No products found in this category.</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>