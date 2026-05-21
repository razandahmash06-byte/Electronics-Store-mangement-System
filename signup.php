<?php
require_once "includes/db.php"; 


function isEmailExist($pdo, $email) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    return $stmt->rowCount() > 0;
}

function insertUser($pdo, $fullname, $email, $birth_date, $gender, $password, $address, $image) {
   
    $sql = "INSERT INTO users 
            (name, email, birth_date, gender, password, address, image, user_type, status)
            VALUES 
            (:name, :email, :birth_date, :gender, :password, :address, :image, 'user', 0)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':name'       => $fullname,
        ':email'      => $email,
        ':birth_date' => $birth_date,
        ':gender'     => $gender,
        ':password'   => $password, 
        ':address'    => $address,  
        ':image'      => $image
    ]);
}


$fullname = $email = $birth_date = $password = $confirm_password = $gender = "";
$fullname_err = $email_err = $birth_date_err = $password_err = $confirm_password_err = $image_err = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname   = trim($_POST["fullname"] ?? '');
    $email      = strtolower(trim($_POST["email"] ?? ''));
    $birth_date = $_POST["birth_date"] ?? '';
    $password   = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';
    $gender     = $_POST["gender"] ?? '';

    
$fullname = trim($_POST["fullname"]);

if (empty($fullname)) {
    $fullname_err = "Name is required.";
} 

elseif (!preg_match("/^[a-zA-Z\s]*$/", $fullname)) {
    $fullname_err = "Only letters and white space allowed.";
} 

elseif (strlen($fullname) < 3) {
    $fullname_err = "Name is too short. Minimum 3 characters required.";
} 

elseif (strlen($fullname) > 50) {
    $fullname_err = "Name is too long. Maximum 50 characters allowed.";
} 

elseif (!strpos($fullname, " ")) {
    $fullname_err = "Please enter your full name (First and Last name).";
}
    if (empty($email)) { 
        $email_err = "Email is required"; 
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email format";
    } elseif (isEmailExist($pdo, $email)) {
        $email_err = "Email already exists!";
    }
   if (empty($birth_date)) {
    $birth_date_err = "Birth date is required.";
} else {
    $date_now = new DateTime();
    $dob = new DateTime($birth_date);
    if ($dob > $date_now) {
        $birth_date_err = "Birth date cannot be in the future.";
    }}

   if (empty($password)) {
    $password_err = "Password is required";
} elseif (strlen($password) < 6) {
    $password_err = "Password must be at least 6 characters";
} 

elseif (
    !preg_match('/[A-Z]/', $password) || 
    !preg_match('/[0-9]/', $password) || 
    !preg_match('/[\W_]/', $password)
) {
    $password_err = "Password must include at least one uppercase letter, one number, and one special character.";
} else {
   
    $strong_password_msg = "Strong password";
}
    if ($password !== $confirm_password)
   {
        $confirm_password_err = "Passwords do not match";
    }

   
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
        $image_err = "Profile image is required";
    } else {
        $file_size = $_FILES['image']['size'];
        $file_tmp  = $_FILES['image']['tmp_name'];
        $image_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($image_extension, $allowed)) {
            $image_err = "Only JPG, JPEG & PNG allowed";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $image_err = "Image size must be less than 2MB";
        } elseif (!getimagesize($file_tmp)) {
            $image_err = "File is not a valid image";
        }
    }

    if (empty($fullname_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err) && empty($image_err) && empty($birth_date_err)) {
        
        $folder = 'uploads/users/';
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $newName = time() . '_' . uniqid() . '.' . $image_extension;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $folder . $newName)) {
          
            $plain_password = $password; 
           
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

           
            if (insertUser($pdo, $fullname, $email, $birth_date, $gender, $hashed_password, $plain_password, $newName)) {
                $success_msg = "Registration successful! Waiting for admin activation.";
                $fullname = $email = $birth_date = $gender = ""; 
            } else {
                $image_err = "Database error occurred.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Electronics Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-color: #5c7c8a; --bg-color: #f4f7f6; }
        body { background-color: var(--bg-color); font-family: 'Segoe UI', Tahoma, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; font-size: 13px; }
        .register-container { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        h4 { color: var(--primary-color); font-weight: 700; text-align: center; margin-bottom: 20px; }
        .form-control { border-radius: 6px; padding: 8px 12px; font-size: 13px; margin-top: 2px; }
        .error-text { color: #d9534f; font-size: 11px; margin-bottom: 5px; }
        .success-text { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 6px; text-align: center; margin-bottom: 15px; font-size: 12px; }
        .btn-register { background-color: var(--primary-color); color: white; padding: 10px; border-radius: 6px; font-weight: 600; margin-top: 15px; border: none; width: 100%; transition: 0.3s; }
        .btn-register:hover { background-color: #4a646f; }
        label { margin-top: 8px; font-weight: 600; color: #777; font-size: 11px; display: block; }
    </style>
</head>
<body>

<div class="register-container">
    <h4>Create Account</h4>

    <?php if($success_msg != ''): ?>
        <div class="success-text"><?= htmlspecialchars($success_msg) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <input type="text" name="fullname" class="form-control" placeholder="Full Name" value="<?= htmlspecialchars($fullname) ?>">
        <div class="error-text"><?= $fullname_err ?></div>

        <input type="email" name="email" class="form-control" placeholder="Email Address" value="<?= htmlspecialchars($email) ?>">
        <div class="error-text"><?= $email_err ?></div>

        <div class="row g-2">
            <div class="col-7">
                <label>Birth Date</label>
                <input type="date" name="birth_date" class="form-control" value="<?= htmlspecialchars($birth_date) ?>">
                <div class="error-text"><?= $birth_date_err ?></div>
            </div>
            <div class="col-5">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="male" <?= $gender == 'male' ? 'selected' : '' ?>>Male</option>
                    <option value="female" <?= $gender == 'female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
        </div>

        <input type="password" name="password" class="form-control" placeholder="Password">
        <div class="error-text"><?= $password_err ?></div>

        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password">
        <div class="error-text"><?= $confirm_password_err ?></div>

        <label>Profile Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <div class="error-text"><?= $image_err ?></div>

        <button type="submit" class="btn btn-register">Register Now</button>
        
        <div class="text-center mt-3">
            <small>Already have an account? <a href="login.php" style="color: var(--primary-color); text-decoration:none; font-weight:bold;">Login</a></small>
        </div>
    </form>
</div>

</body>
</html>