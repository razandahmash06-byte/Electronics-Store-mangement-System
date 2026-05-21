<?php
require_once "includes/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$email = $password = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ''));
    $password = $_POST["password"] ?? '';

    if (empty($email) || empty($password)) {
        $error_msg = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
         
            if (password_verify($password, $user['password'])) {
                
           
                if ($user['status'] == 0) {
                    $error_msg = "Your account is pending admin activation.";
                } else {
                 
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_type'] = $user['user_type']; 

                    header("Location: index.php");
                    exit();
                }
            } else {
                $error_msg = "Invalid email or password.";
            }
        } else {
            $error_msg = "No account found with this email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - ElectroStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-container { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); width: 100%; max-width: 380px; }
        .btn-login { background-color: #5c7c8a; color: white; width: 100%; padding: 10px; border-radius: 6px; border: none; font-weight: 600; margin-top: 15px; }
        .error-box { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="login-container">
    <h4 class="text-center mb-4">Login</h4>

    <?php if($error_msg): ?>
        <div class="error-box"><?= $error_msg ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn btn-login">Login Now</button>
        <div class="text-center mt-3">
            <small>Don't have an account? <a href="signup.php" style="color: #5c7c8a; text-decoration:none; font-weight:bold;">Register</a></small>
        </div>
    </form>
</div>

</body>
</html>