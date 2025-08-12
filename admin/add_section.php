<?php
session_start();

// ** Admin login check **
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // For add_section.php
    $redirect_url = 'add_section.php';
    $_SESSION['redirect_after_login'] = $redirect_url;

    header('Location: login.php');
    exit();
}

// ** Session timeout logic **
$timeout = 20 * 60; // 20 minutes
if (isset($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > $timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}
$_SESSION['admin_last_active'] = time(); // Update last activity time

require_once '../config/database.php';

$name = $description = $display_order = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $display_order = intval($_POST['display_order'] ?? 0);

    // Generate slug from name
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
    $slug = trim($slug, '-');

    if ($name === '') {
        $errors[] = 'Section name is required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO sections (name, slug, description, display_order, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->bind_param('sssi', $name, $slug, $description, $display_order);
        if ($stmt->execute()) {
            header('Location: dashboard.php?added=1');
            exit();
        } else {
            $errors[] = 'Failed to add section.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php include '../includes/admin_header.php'; ?>
<main class="flex-fill">
<div class="container py-5">
    <h1 class="mb-4 fw-bold"><i class="fas fa-plus"></i> New Section</h1>
    <div class="mb-4 text-muted">Create a new service section for your website</div>
    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo '<div>' . htmlspecialchars($e) . '</div>'; ?>
        </div>
    <?php endif; ?>
    <form method="POST" class="bg-white rounded-3 shadow-sm p-4" style="max-width:500px;">
        <div class="mb-3">
            <label class="form-label fw-bold">Section Name *</label>
            <input type="text" name="name" class="form-control" required placeholder="e.g., Furniture, Plumbing, Renovation" value="<?php echo htmlspecialchars($name); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Describe the services offered in this section"><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Display Order</label>
            <input type="number" name="display_order" class="form-control" value="<?php echo htmlspecialchars($display_order); ?>">
            <div class="form-text">Lower numbers appear first on the website</div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Create Section</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</main>
<?php include '../includes/footer.php'; ?>
<script>
window.addEventListener('unload', function() {
    if (navigator.sendBeacon) {
        navigator.sendBeacon('session_destroyer.php');
    } else {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'session_destroyer.php', false);
        xhr.send();
    }
});
</script>
</body>
</html>
