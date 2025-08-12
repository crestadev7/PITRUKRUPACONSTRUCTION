<?php
session_start();

// ** Admin login check **
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Preserve section ID in redirect for edit_section.php
    $redirect_url = 'edit_section.php?id=' . ($_GET['id'] ?? 0);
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
    exit();
}
$_SESSION['admin_last_active'] = time(); // Update last activity time

require_once '../config/database.php';

// Get section ID
$section_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($section_id <= 0) {
    die('Invalid section ID.');
}

// Fetch section details
$stmt = $conn->prepare('SELECT * FROM sections WHERE id = ?');
$stmt->bind_param('i', $section_id);
$stmt->execute();
$section = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$section) die('Section not found.');

// Handle section update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_section'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $order = intval($_POST['display_order'] ?? 1);
    if ($name) {
        $stmt = $conn->prepare('UPDATE sections SET name=?, description=?, id=? WHERE id=?');
        $stmt->bind_param('ssii', $name, $desc, $order, $section_id);
        $stmt->execute();
        $stmt->close();
        header('Location: dashboard.php');
        exit();
    }
}

// Handle media upload
$upload_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_media'])) {
    if (!empty($_FILES['media_files']['name'][0])) {
        foreach ($_FILES['media_files']['name'] as $i => $name) {
            $tmp = $_FILES['media_files']['tmp_name'][$i];
            $type = $_FILES['media_files']['type'][$i];
            $size = $_FILES['media_files']['size'][$i];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['png','jpg','jpeg','gif','mp4','mov','avi','webm'];
            if (!in_array($ext, $allowed) || $size > 16*1024*1024) continue;
            $newname = uniqid()."_".basename($name);
            $dest = '../uploads/' . $newname;
            if (move_uploaded_file($tmp, $dest)) {
                $mtype = in_array($ext, ['mp4','mov','avi','webm']) ? 'video' : 'image';
                $stmt = $conn->prepare('INSERT INTO media (section_id, filename, type) VALUES (?, ?, ?)');
                $stmt->bind_param('iss', $section_id, $newname, $mtype);
                $stmt->execute();
                $stmt->close();
            }
        }
        header('Location: edit_section.php?id='.$section_id);
        exit();
    } else {
        $upload_error = 'No files selected.';
    }
}

// Handle set master video
if (isset($_POST['set_master']) && isset($_POST['master_video'])) {
    $mid = intval($_POST['master_video']);
    $conn->query("UPDATE media SET featured=0 WHERE section_id=$section_id AND type='video'");
    $conn->query("UPDATE media SET featured=1 WHERE id=$mid AND section_id=$section_id");
    header('Location: edit_section.php?id='.$section_id);
    exit();
}

// Handle delete media
if (isset($_GET['delete_media'])) {
    $mid = intval($_GET['delete_media']);
    $media = $conn->query("SELECT filename FROM media WHERE id=$mid AND section_id=$section_id")->fetch_assoc();
    if ($media) {
        @unlink('../uploads/'.$media['filename']);
        $conn->query("DELETE FROM media WHERE id=$mid");
    }
    header('Location: edit_section.php?id='.$section_id);
    exit();
}

// Fetch media for this section
$media = $conn->query("SELECT * FROM media WHERE section_id=$section_id");
$videos = $conn->query("SELECT * FROM media WHERE section_id=$section_id AND type='video'");
$master = $conn->query("SELECT id FROM media WHERE section_id=$section_id AND type='video' AND featured=1")->fetch_assoc();
$master_id = $master['id'] ?? '';
?>
<!-- HTML part remains same -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Section</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php include '../includes/admin_header.php'; ?>
<main class="flex-fill">
<div class="container py-4">
    <h2 class="mb-4"><i class="fas fa-edit"></i> Edit Section</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-bold"><i class="fas fa-info-circle"></i> Section Details</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="update_section" value="1">
                        <div class="mb-3">
                            <label class="form-label">Section Name *</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($section['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($section['description']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Display Order</label>
                            <input type="number" class="form-control" name="display_order" value="<?php echo htmlspecialchars($section['id']); ?>" min="1" required>
                            <small class="text-muted">Lower numbers appear first on the website</small>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Section</button>
                        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header fw-bold"><i class="fas fa-images"></i> Media Gallery</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="upload_media" value="1">
                        <div class="mb-3">
                            <label class="form-label">Upload Images & Videos</label>
                            <input type="file" class="form-control" name="media_files[]" multiple accept="image/*,video/*">
                            <small class="text-muted">Supported formats: PNG, JPG, GIF, MP4, MOV, AVI, WEBM. Max size: 16MB per file</small>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Upload Files</button>
                        <?php if ($upload_error): ?>
                            <div class="alert alert-danger mt-2"><?php echo $upload_error; ?></div>
                        <?php endif; ?>
                    </form>
                    <hr>
                    <h6>Uploaded Media (<?php echo $media->num_rows; ?>)</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <?php while ($m = $media->fetch_assoc()): ?>
                            <div class="border rounded p-2 position-relative" style="width:180px;">
                                <?php if ($m['type'] === 'video'): ?>
                                    <video src="../uploads/<?php echo htmlspecialchars($m['filename']); ?>" controls style="width:100%;height:100px;object-fit:cover;"></video>
                                <?php else: ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($m['filename']); ?>" style="width:100%;height:100px;object-fit:cover;" />
                                <?php endif; ?>
                                <?php if ($m['type'] === 'video'): ?>
                                    <?php if ($m['id'] == $master_id): ?>
                                        <span class="badge bg-success position-absolute top-0 start-0 m-1">Master</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <a href="edit_section.php?id=<?php echo $section_id; ?>&delete_media=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="return confirm('Delete this media?')"><i class="fas fa-trash"></i></a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <hr>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Master Video</label>
                            <select name="master_video" class="form-select">
                                <option value="">-- Select --</option>
                                <?php while ($v = $videos->fetch_assoc()): ?>
                                    <option value="<?php echo $v['id']; ?>" <?php if ($v['id'] == $master_id) echo 'selected'; ?>><?php echo htmlspecialchars($v['filename']); ?></option>
                                <?php endwhile; ?>
                            </select>
                            <small class="text-muted">This video will be displayed prominently with the section description on your website</small>
                        </div>
                        <button type="submit" name="set_master" class="btn btn-info"><i class="fas fa-check-circle"></i> Set Master</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
