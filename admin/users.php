<?php
require_once "../includes/db.php";
include "../includes/header.php";


if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../index.php"); exit();
}

$success_msg = $error_msg = "";
$edit_user = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_user = $stmt->fetch();
}

if (isset($_POST['save_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $user_type = $_POST['user_type'];
    $password = $_POST['password'];
    $status = $_POST['status']; 
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : null;

    $errors = []; 

    if (empty($name)) {
        $errors[] = "Full Name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s\x{0600}-\x{06FF}]*$/u", $name)) {
        $errors[] = "Name should only contain letters and spaces.";
    } elseif (mb_strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    } elseif (!strpos($name, " ")) {
        $errors[] = "Please enter a full name (at least two parts).";
    }


    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        if ($user_id) {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->execute([$email, $user_id]);
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
        }
        if ($check->rowCount() > 0) {
            $errors[] = "This email is already registered.";
        }
    }

    
    if (!$user_id && empty($password)) {
        $errors[] = "Password is required for new accounts.";
    } elseif (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/\d/', $password) || !preg_match('/[\W_]/', $password)) {
            $errors[] = "Password must include an uppercase letter, a number, and a special character.";
        }
    }

    
    if (empty($errors)) {
        if ($user_id) {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, user_type = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $email, $user_type, $status, $user_id]);
            
            if (!empty($password)) {
                $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed_pw, $user_id]);
            }
            $success_msg = "User updated successfully!";
            $edit_user = null; 
        } else {
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, user_type, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_pw, $user_type, $status]);
            $success_msg = "New user created successfully!";
        }
    } else {
        $error_msg = implode("<br>", $errors);
    }
}
if (isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $current_status = (int)$_GET['curr'];
    if ($id != $_SESSION['user_id']) {
        $new_status = ($current_status == 1) ? 0 : 1;
        $pdo->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$new_status, $id]);
    }
    header("Location: users.php"); exit();
}

if (isset($_GET['toggle_role'])) {
    $id = (int)$_GET['toggle_role'];
    if ($id != $_SESSION['user_id']) {
        $new_role = ($_GET['role'] === 'admin') ? 'user' : 'admin';
        $pdo->prepare("UPDATE users SET user_type = ? WHERE id = ?")->execute([$new_role, $id]);
    }
    header("Location: users.php"); exit();
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id != $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
    header("Location: users.php"); exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i><?= $edit_user ? "Modify User" : "Add New User" ?></h5>
                </div>
                <div class="card-body p-4">
                    <?php if($success_msg): ?> <div class="alert alert-success border-0 shadow-sm"><?= $success_msg ?></div> <?php endif; ?>
                    <?php if($error_msg): ?> <div class="alert alert-danger border-0 shadow-sm"><?= $error_msg ?></div> <?php endif; ?>

                    <form method="POST">
                        <?php if($edit_user): ?> <input type="hidden" name="user_id" value="<?= $edit_user['id'] ?>"> <?php endif; ?>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $edit_user['name'] ?? '' ?>" placeholder="e.g. Razan Ahmed" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?= $edit_user['email'] ?? '' ?>" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Password <?= $edit_user ? "<small class='text-muted'>(Leave blank to keep current)</small>" : "" ?></label>
                            <input type="password" name="password" class="form-control" <?= $edit_user ? "" : "required" ?>>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Role</label>
                                <select name="user_type" class="form-select">
                                    <option value="user" <?= (isset($edit_user) && $edit_user['user_type'] == 'user') ? 'selected' : '' ?>>User</option>
                                    <option value="admin" <?= (isset($edit_user) && $edit_user['user_type'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" <?= (isset($edit_user) && $edit_user['status'] == 1) ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= (isset($edit_user) && $edit_user['status'] == 0) ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" name="save_user" class="btn btn-primary py-2"><?= $edit_user ? "Save Changes" : "Create Account" ?></button>
                            <?php if($edit_user): ?> <a href="users.php" class="btn btn-outline-secondary">Cancel Edit</a> <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">User Details</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $u): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-soft-primary text-primary rounded-circle p-2 me-3 text-center" style="width:40px; background:#eef2ff">
                                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($u['name']) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($u['email']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="?toggle_role=<?= $u['id'] ?>&role=<?= $u['user_type'] ?>" class="text-decoration-none">
                                            <span class="badge rounded-pill <?= $u['user_type']=='admin'?'bg-danger':'bg-primary' ?>">
                                                <?= strtoupper($u['user_type']) ?>
                                            </span>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="?toggle_status=<?= $u['id'] ?>&curr=<?= $u['status'] ?? 1 ?>" class="text-decoration-none">
                                            <span class="badge rounded-pill <?= ($u['status'] ?? 1) == 1 ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= ($u['status'] ?? 1) == 1 ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                                            <a href="?edit=<?= $u['id'] ?>" class="btn btn-sm btn-light border me-1"><i class="fas fa-edit text-info"></i> Edit</a>
                                            <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete user?')"><i class="fas fa-trash"></i></a>
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark border p-2">You</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>