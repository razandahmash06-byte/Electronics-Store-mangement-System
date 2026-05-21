<?php
require_once "../includes/db.php";
include "../includes/header.php";


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$success_msg = $error_msg = "";
$edit_cat = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $edit_cat = $stmt->fetch();
}

if (isset($_POST['save_category'])) {
    $cat_name = trim($_POST['cat_name']);
    $cat_id = isset($_POST['cat_id']) ? (int)$_POST['cat_id'] : null;

    if (empty($cat_name)) {
        $error_msg = "Please enter a category name.";
    } elseif (mb_strlen($cat_name) < 3) {
        $error_msg = "Category name must be at least 3 characters long.";
    }elseif (!preg_match("/^[a-zA-Z\s]*$/",$cat_name)) {
    $error_msg = "Only letters and white space allowed.";
}  else {
       
        $cat_name_lower = mb_strtolower($cat_name, 'UTF-8');
        
        if ($cat_id) {
           
            $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE LOWER(category_name) = ? AND id != ?");
            $check->execute([$cat_name_lower, $cat_id]);
        } else {
            
            $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE LOWER(category_name) = ?");
            $check->execute([$cat_name_lower]);
        }

        if ($check->fetchColumn() > 0) {
            $error_msg = "The category '$cat_name' already exists!";
        } else {
           
            if ($cat_id) {
                $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE id = ?");
                $result = $stmt->execute([$cat_name, $cat_id]);
                $success_msg = "Category updated successfully!";
                $edit_cat = null; 
            } else {
                $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
                $result = $stmt->execute([$cat_name]);
                $success_msg = "New category added successfully!";
            }
        }
    }
}


if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    header("Location: categories.php");
    exit();
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4 fw-bold text-dark">
                        <?= $edit_cat ? "<i class='fas fa-edit me-2'></i>Update Category" : "<i class='fas fa-plus-circle me-2'></i>Add New Category" ?>
                    </h5>
                    
                    <?php if($success_msg): ?> 
                        <div class="alert alert-success border-0 shadow-sm animate__animated animate__fadeIn"><?= $success_msg ?></div> 
                    <?php endif; ?>
                    
                    <?php if($error_msg): ?> 
                        <div class="alert alert-danger border-0 shadow-sm animate__animated animate__shakeX"><?= $error_msg ?></div> 
                    <?php endif; ?>
                    
                    <form method="POST">
                        <?php if($edit_cat): ?> 
                            <input type="hidden" name="cat_id" value="<?= $edit_cat['id'] ?>"> 
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category Name</label>
                            <input type="text" name="cat_name" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($edit_cat['category_name'] ?? '') ?>" 
                                   required placeholder="e.g. Smartphones">
                            <div class="form-text text-muted">Must be unique and at least 3 characters.</div>
                        </div>
                        
                        <button type="submit" name="save_category" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                            <?= $edit_cat ? "Update Now" : "Save Category" ?>
                        </button>
                        
                        <?php if($edit_cat): ?> 
                            <a href="categories.php" class="btn btn-outline-secondary w-100 mt-2">Cancel Edit</a> 
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th class="py-3">#ID</th>
                                    <th class="py-3">Category Name</th>
                                    <th class="py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($categories) > 0): ?>
                                    <?php foreach($categories as $cat): ?>
                                    <tr class="text-center">
                                        <td><span class="badge bg-light text-dark border">#<?= $cat['id'] ?></span></td>
                                        <td class="fw-bold text-primary"><?= htmlspecialchars($cat['category_name']) ?></td>
                                        <td>
                                            <a href="?edit=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-info me-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete this category?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                            No categories found. Start by adding one!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>