<?php
$cookieParams = session_get_cookie_params();
session_set_cookie_params([
    'lifetime' => 0, // Session cookie expires when browser closes
    'path' => $cookieParams['path'],
    'domain' => $cookieParams['domain'],
    'secure' => $cookieParams['secure'],
    'httponly' => $cookieParams['httponly'],
    'samesite' => $cookieParams['samesite'] ?? 'Lax',
]);
session_start();
$timeout = 20 * 60;
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > $timeout)) {
        session_unset();
        session_destroy();
    } else {
        $_SESSION['admin_last_active'] = time();
        header('Location: dashboard.php');
        exit();
    }
}
require_once '../config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $conn->prepare('SELECT password FROM admins WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($db_password);
        if ($stmt->fetch()) {
            // Try password_verify first
            if (password_verify($password, $db_password)) {
                $login_success = true;
            } else {
                // If not hashed, check plain text match
                $login_success = ($password === $db_password);
            }
            if ($login_success) {
                session_regenerate_id(true); // Prevent session fixation
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                $_SESSION['admin_name'] = $username;
                $_SESSION['admin_last_active'] = time();
                // Redirect to the page user wanted before login, or dashboard by default
                $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
                unset($_SESSION['redirect_after_login']);
                header('Location: ' . $redirect);
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        } else {
            $error = 'Invalid username or password.';
        }
        $stmt->close();
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<?php include '../includes/admin_header.php'; ?>
<main class="flex-fill d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4 p-3 p-md-4">
                    <div class="text-center mb-4">
                        <div style="font-size:3rem; color:#22577A;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <h2 class="fw-bold mb-1" style="color:#22577A;">Admin Login</h2>
                        <div class="text-muted mb-2">Access the construction management system</div>
                    </div>
                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center py-2"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" name="username" placeholder="Enter your username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group" id="show_hide_password">
                                <span class="input-group-text bg-white"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
                                <button class="btn btn-outline-secondary border-0" type="button" id="togglePassword" tabindex="-1"><i class="fa fa-eye"></i></button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fas fa-sign-in-alt me-1"></i> Login</button>
                    </form>
                    <hr class="my-4">
                    <div class="text-center">
                        <a href="../index.php" class="text-decoration-none" style="color:#22577A;"><i class="fas fa-arrow-left me-1"></i> Back to Website</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </main>
<?php include '../includes/footer.php'; ?>
<script>
// Show/hide password toggle
document.getElementById('togglePassword').addEventListener('click', function() {
    var passwordInput = document.getElementById('password');
    var icon = this.querySelector('i');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>
</body>
</html>
