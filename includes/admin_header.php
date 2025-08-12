</style>
<style>
/* Custom admin dropdown hover color */
.dropdown-menu[style*='#2C5283'] .dropdown-item:hover, .dropdown-menu[style*='#2C5283'] .dropdown-item:focus {
  background-color: #365c85 !important;
  color: #fff !important;
}
</style>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/config/database.php';
$session_username = $_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? '';
$admin_name = 'Admin';
if ($session_username) {
    $stmt = $conn->prepare('SELECT username FROM admins WHERE username = ?');
    $stmt->bind_param('s', $session_username);
    $stmt->execute();
    $stmt->bind_result($db_username);
    if ($stmt->fetch() && $db_username) {
        $admin_name = $db_username;
    } else {
        $admin_name = $session_username;
    }
    $stmt->close();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top" style="background:#2C5283 !important;">
  <div class="container-fluid px-3">
    <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
      <img src="../assets/img/logo-main.webp" alt="Logo" class="rounded-2" style="height:44px; min-width:44px;" onerror="this.style.display='none';">
      <span class="fw-bold">PITRUKRUPA <span style="color:#f89b3c;">ADMIN</span></span>
    </a>
    <?php if (basename($_SERVER['PHP_SELF']) !== 'login.php'): ?>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../index.php" target="_blank">View Website</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($admin_name); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="adminDropdown" style="background:#2C5283;">
            <li><a class="dropdown-item" href="admin_detail.php" style="color:#fff;">View Details</a></li>
            <li><a class="dropdown-item" href="logout.php" style="color:#fff;">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
    <?php endif; ?>
  </div>
</nav>
