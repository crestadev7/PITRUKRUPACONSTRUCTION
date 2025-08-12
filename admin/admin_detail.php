<?php
session_start();
// You can remove the login requirement for this page by commenting out the next lines:
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
//     header('Location: login.php');
//     exit();
// }
require_once '../config/database.php';

$success = $error = '';

// Handle username change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_username'])) {
    $new_username = trim($_POST['new_username'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $current_user = $_SESSION['admin_username'] ?? '';
    if (!$current_user && isset($_POST['current_username'])) {
        $current_user = trim($_POST['current_username']);
    }
    if (!$current_user && isset($_SESSION['admin_name'])) {
        $current_user = $_SESSION['admin_name'];
    }
    if (!$current_user && isset($conn)) {
        $result = $conn->query("SELECT username FROM admins LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $current_user = $row['username'];
        }
    }
    if ($new_username && $current_password && $current_user) {
        $stmt = $conn->prepare('SELECT password FROM admins WHERE username = ?');
        $stmt->bind_param('s', $current_user);
        $stmt->execute();
        $stmt->bind_result($hashed);
        $stmt->fetch();
        $stmt->close();
        if ($hashed && $current_password === $hashed) {
            $stmt = $conn->prepare('UPDATE admins SET username = ? WHERE username = ?');
            $stmt->bind_param('ss', $new_username, $current_user);
            if ($stmt->execute()) {
                $_SESSION['admin_username'] = $new_username;
                $_SESSION['admin_name'] = $new_username;
                session_write_close();
                $success = 'Username updated successfully!';
            } else {
                $error = 'Failed to update username.';
            }
            $stmt->close();
        } else {
            $error = 'Current password is incorrect.';
        }
    } else if (!$current_user) {
        $error = 'Session error: No admin username found.';
    } else {
        $error = 'All fields are required.';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $current_user = $_SESSION['admin_username'] ?? '';
    if (!$current_user && isset($_POST['current_username'])) {
        $current_user = trim($_POST['current_username']);
    }
    if ($old_password && $new_password && $confirm_password && $current_user) {
        if ($new_password !== $confirm_password) {
            $error = 'New passwords do not match.';
        } else {
            $stmt = $conn->prepare('SELECT password FROM admins WHERE username = ?');
            $stmt->bind_param('s', $current_user);
            $stmt->execute();
            $stmt->bind_result($hashed);
            $stmt->fetch();
            $stmt->close();
            if ($hashed && $old_password === $hashed) {
                $stmt = $conn->prepare('UPDATE admins SET password = ? WHERE username = ?');
                $stmt->bind_param('ss', $new_password, $current_user);
                if ($stmt->execute()) {
                    $_SESSION['admin_name'] = $current_user;
                    $success = 'Password updated successfully!';
                } else {
                    $error = 'Failed to update password.';
                }
                $stmt->close();
            } else {
                $error = 'Old password is incorrect.';
            }
        }
    } else if (!$current_user) {
        $error = 'Session error: No admin username found.';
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
    <title>Admin Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/user-header.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="https://kit.fontawesome.com/2b8e2e6e7b.js" crossorigin="anonymous"></script>
    <style>
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: #f4f8fb;
        }
        header.navbar, .navbar {
            margin-bottom: 0;
        }
        main.container {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }
        .input-group-text {
            display: flex !important;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .input-group-text .toggle-password {
            display: inline-block !important;
            color: #22577A !important;
            font-size: 1.2rem !important;
            user-select: none !important;
            width: 25px;
            text-align: center;
        }
    </style>
</head>
<body>
<?php include '../includes/admin_header.php'; ?>
<main class="container py-4">
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8 text-center">
            <h2 class="display-5 fw-bold mb-2" style="letter-spacing:1px;"><i class="fas fa-user-shield text-primary me-2"></i>Admin Profile & Security</h2>
            <p class="lead text-secondary">Manage your admin account details and password securely.</p>
        </div>
    </div>
    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm col-lg-8 mx-auto"> <?php echo htmlspecialchars($success); ?> </div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger shadow-sm col-lg-8 mx-auto"> <?php echo htmlspecialchars($error); ?> </div>
    <?php endif; ?>
    <div class="row g-4 justify-content-center">
        <!-- Change Username -->
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-primary bg-gradient text-white rounded-top-4 py-3 d-flex align-items-center">
                    <i class="fas fa-user-edit fa-lg me-2"></i>
                    <span class="fw-semibold">Change Username</span>
                </div>
                <div class="card-body bg-light rounded-bottom-4">
                    <form method="POST" autocomplete="off">
                        <input type="hidden" name="change_username" value="1">
                        <div class="mb-3">
                            <label for="new_username" class="form-label fw-semibold">New Username</label>
                            <input type="text" class="form-control form-control-lg" name="new_username" id="new_username" required placeholder="Enter new username">
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="current_password" id="current_password" required placeholder="Enter current password">
                                <span class="input-group-text bg-white px-3">
                                    <i class="fas fa-eye toggle-password" data-target="current_password"></i>
                                </span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"><i class="fas fa-save me-1"></i>Update Username</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Change Password -->
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-success bg-gradient text-white rounded-top-4 py-3 d-flex align-items-center">
                    <i class="fas fa-key fa-lg me-2"></i>
                    <span class="fw-semibold">Change Password</span>
                </div>
                <div class="card-body bg-light rounded-bottom-4">
                    <form method="POST" autocomplete="off">
                        <input type="hidden" name="change_password" value="1">
                        <div class="mb-3 position-relative">
                            <label for="old_password" class="form-label fw-semibold">Old Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="old_password" id="old_password" required placeholder="Enter old password">
                                <span class="input-group-text bg-white px-3">
                                    <i class="fas fa-eye toggle-password" data-target="old_password"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="new_password" class="form-label fw-semibold">New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="new_password" id="new_password" required placeholder="Enter new password">
                                <span class="input-group-text bg-white px-3">
                                    <i class="fas fa-eye toggle-password" data-target="new_password"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3 position-relative">
                            <label for="confirm_password" class="form-label fw-semibold">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" name="confirm_password" id="confirm_password" required placeholder="Confirm new password">
                                <span class="input-group-text bg-white px-3">
                                    <i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
                                </span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold"><i class="fas fa-key me-1"></i>Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (icon) {
        const span = icon.closest('.input-group-text'); // clickable area

        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');

        span.addEventListener('click', function () {
            const targetId = icon.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);

            if (!passwordInput) return;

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
    });
});
</script>
</body>
</html>
