<?php
require_once "includes/db.php";
include "includes/header.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$errors = [];


$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
   
    $new_name   = trim($_POST['name']);
    $new_email  = trim($_POST['email']);
    $new_gender = $_POST['gender'];
    $new_pass   = $_POST['password'];
    $image_name = $user['image'];

    
    if (empty($new_name)) {
        $errors[] = "Name is required.";
    } 
    elseif (!preg_match("/^[a-zA-Z\s\x{0600}-\x{06FF}]*$/u", $new_name)) {
        $errors[] = "Only letters and white space allowed in name.";
    } 
    elseif (mb_strlen($new_name) < 3) {
        $errors[] = "Name is too short. Minimum 3 characters required.";
    } 
    elseif (mb_strlen($new_name) > 50) {
        $errors[] = "Name is too long. Maximum 50 characters allowed.";
    } 
    elseif (!strpos($new_name, " ")) {
        $errors[] = "Please enter your full name (First and Last name).";
    }

   
    if (empty($new_email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email format.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->execute([$new_email, $user_id]);
        if ($check->rowCount() > 0) {
            $errors[] = "This email is already in use by another account.";
        }
    }

    if (!empty($new_pass)) {
        if (strlen($new_pass) < 6) {
            $errors[] = "Password must be at least 6 characters long.";
        } 
        elseif (
            !preg_match('/[A-Z]/', $new_pass) ||   
            !preg_match('/\d/', $new_pass) ||      
            !preg_match('/[\W_]/', $new_pass)     
        ) {
            $errors[] = "Password must contain at least one uppercase letter, one number, and one special character.";
        }
    }

    
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] === 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; 

        $file_type = $_FILES['new_image']['type'];
        $file_size = $_FILES['new_image']['size'];
        $ext = strtolower(pathinfo($_FILES['new_image']['name'], PATHINFO_EXTENSION));

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Invalid image format. Only JPG, PNG, and WebP are allowed.";
        } elseif ($file_size > $max_size) {
            $errors[] = "Image size is too large. Maximum limit is 2MB.";
        } else {
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            $upload_path = 'uploads/users/' . $image_name;

            if (move_uploaded_file($_FILES['new_image']['tmp_name'], $upload_path)) {
                if (!empty($user['image']) && file_exists('uploads/users/' . $user['image'])) {
                    unlink('uploads/users/' . $user['image']);
                }
            } else {
                $errors[] = "Error uploading the image.";
            }
        }
    }

  
    if (empty($errors)) {
       
        if (!empty($new_pass)) {
            $password_to_save = $new_pass;
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        } else {
        
            $password_to_save = $user['address'];
            $hashed_pass = $user['password'];
        }
        
        $sql = "UPDATE users SET name = ?, email = ?, password = ?, address = ?, gender = ?, image = ? WHERE id = ?";
        $update_stmt = $pdo->prepare($sql);
        
        if ($update_stmt->execute([$new_name, $new_email, $hashed_pass, $password_to_save, $new_gender, $image_name, $user_id])) {
            $success_msg = "Your profile has been updated successfully!";
            
           
            $user['name'] = $new_name;
            $user['email'] = $new_email;
            $user['gender'] = $new_gender;
            $user['image'] = $image_name;
            $user['address'] = $password_to_save;
        } else {
            $errors[] = "Database error. Please try again.";
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0">Edit Personal Profile</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($success_msg): ?>
                        <div class="alert alert-success border-0 shadow-sm"><?= $success_msg ?></div>
                    <?php endif; ?>

                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger border-0 shadow-sm">
                            <ul class="mb-0">
                                <?php foreach($errors as $err): ?> <li><?= $err ?></li> <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="text-center mb-4">
                            <img src="uploads/users/<?= $user['image'] ?>" class="rounded-circle border" width="100" height="100" style="object-fit: cover;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Password <small class="text-muted">(Leave blank to keep current)</small></label>
                            <input type="password" name="password" class="form-control" placeholder="New password">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Male" <?= ($user['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= ($user['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Change Profile Picture</label>
                            <input type="file" name="new_image" class="form-control">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark py-2 fw-bold">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>