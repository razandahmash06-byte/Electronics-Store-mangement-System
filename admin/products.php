<?php
require_once "../includes/db.php";
include "../includes/header.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php"); exit();
}

$success_msg = $error_msg = "";
$edit_product = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_product = $stmt->fetch();
}

if (isset($_POST['save_product'])) {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $status = (int)$_POST['status'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;

    if (mb_strlen($name) < 3) {
        $error_msg = "Name must be at least 3 characters!";
    } elseif ($price <= 0) {
        $error_msg = "Please enter a valid price!";
    } else {
        if ($product_id) {
            $check = $pdo->prepare("SELECT id FROM products WHERE LOWER(name) = ? AND id != ?");
            $check->execute([strtolower($name), $product_id]);
        } else {
         
            $check = $pdo->prepare("SELECT id FROM products WHERE LOWER(name) = ?");
            $check->execute([strtolower($name)]);
        }

        if ($check->rowCount() > 0) {
            $error_msg = "This product name already exists! Please use a different name.";
        } else {
            
            $image_name = $edit_product['image'] ?? null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];

                if (!in_array($ext, $allowed)) {
                    $error_msg = "Invalid image format!";
                } else {
                    $newName = time() . "_" . uniqid() . "." . $ext;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/products/' . $newName)) {
                        if ($product_id && !empty($edit_product['image'])) {
                            @unlink('../uploads/products/' . $edit_product['image']);
                        }
                        $image_name = $newName;
                    }
                }
            }

            if (empty($error_msg)) {
                if ($product_id) {
                    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, category_id=?, status=?, image=? WHERE id=?");
                    $stmt->execute([$name, $price, $category_id, $status, $image_name, $product_id]);
                    $success_msg = "Product updated successfully!";
                    $edit_product = null; 
                } else {
                    if ($image_name) {
                        $stmt = $pdo->prepare("INSERT INTO products (name, price, image, category_id, status) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$name, $price, $image_name, $category_id, $status]);
                        $success_msg = "Product added successfully!";
                    } else { 
                        $error_msg = "An image is required for new products!"; 
                    }
                }
            }
        }
    }
}


if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img) @unlink('../uploads/products/' . $img); // حذف من المجلد

    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header("Location: products.php"); exit();
}

if (isset($_GET['toggle'])) {
    $new = ($_GET['curr'] == 1) ? 0 : 1;
    $pdo->prepare("UPDATE products SET status = ? WHERE id = ?")->execute([$new, (int)$_GET['toggle']]);
    header("Location: products.php"); exit();
}


$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$products = $pdo->query("SELECT p.*, c.category_name as cat_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>

<div class="container-fluid mt-4">
   

    <div class="row">
        <div class="col-md-3">
            <?php if($error_msg): ?>
                   <div class="alert alert-danger p-2 small"><?= $error_msg ?></div>
            <?php endif; ?>
    
             <?php if($success_msg): ?>
                      <div class="alert alert-success p-2 small"><?= $success_msg ?></div>
             <?php endif; ?>
            <div class="card shadow-sm border-0 p-3">
                <h5 class="mb-4 text-center"><?= $edit_product ? "Edit Product" : "New Product" ?></h5>
                <form method="POST" enctype="multipart/form-data">
                    <?php if($edit_product): ?> <input type="hidden" name="product_id" value="<?= $edit_product['id'] ?>"> <?php endif; ?>
                    <div class="mb-2">
                        <label class="small fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= $edit_product['name'] ?? '' ?>" required minlength="3">
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Price</label>
                        <input type="number" name="price" step="0.01" class="form-control" value="<?= $edit_product['price'] ?? '' ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (isset($edit_product) && $edit_product['category_id']==$c['id'])?'selected':'' ?>><?= $c['category_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold">Status</label>
                        <select name="status" class="form-control">
                            <option value="1" <?= (isset($edit_product) && $edit_product['status']==1)?'selected':'' ?>>Active</option>
                            <option value="0" <?= (isset($edit_product) && $edit_product['status']==0)?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Product Image</label>
                        <?php if(isset($edit_product)): ?>
                            <div class="mb-2"><img src="../uploads/products/<?= $edit_product['image'] ?>" width="50"></div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" name="save_product" class="btn btn-dark w-100"><?= $edit_product ? "Update Changes" : "Save Product" ?></button>
                    <?php if($edit_product): ?> <a href="products.php" class="btn btn-link btn-sm w-100 mt-2">Cancel</a> <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm border-0 p-3">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark"><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td><img src="../uploads/products/<?= $p['image'] ?>" width="45" height="45" style="object-fit:cover; border-radius:5px;"></td>
                            <td class="fw-bold"><?= htmlspecialchars($p['name']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $p['cat_name'] ?></span></td>
                            <td class="text-success fw-bold">$<?= number_format($p['price'], 2) ?></td>
                            <td>
                                <a href="?toggle=<?= $p['id'] ?>&curr=<?= $p['status'] ?>" class="btn btn-sm <?= $p['status']==1?'btn-success':'btn-warning' ?>">
                                    <?= $p['status']==1?'Active':'Inactive' ?>
                                </a>
                            </td>
                            <td>
                                <a href="?edit=<?= $p['id'] ?>" class="btn btn-info btn-sm text-white">Edit</a>
                                <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product and its image?')">Del</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>