<?php
session_start();
// ** IMPORTANT: Add this security check back at the top **
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Optional: Store the page they were trying to access
    $_SESSION['redirect_after_login'] = 'dashboard.php'; 
    header('Location: login.php');
    exit();
}

// ** Add session timeout logic **
$timeout = 20 * 60; // 20 minutes
if (isset($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > $timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}
$_SESSION['admin_last_active'] = time(); // Update last activity time

require_once '../config/database.php';

// ... rest of your dashboard.php code

// ✅ SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['redirect_after_login'] = 'dashboard.php';
    header('Location: login.php');
    exit();
}

// ✅ SESSION TIMEOUT (20 minutes)
$timeout = 20 * 60;
if (isset($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > $timeout)) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit();
}
$_SESSION['admin_last_active'] = time();

require_once '../config/database.php';

// ✅ DELETE SECTION LOGIC
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_section_id'])) {
    $delete_id = intval($_POST['delete_section_id']);

    // Delete media files
    $media = $conn->query("SELECT filename FROM media WHERE section_id=$delete_id");
    if ($media && $media->num_rows > 0) {
        while ($m = $media->fetch_assoc()) {
            $file = '../uploads/' . basename($m['filename']);
            if (file_exists($file)) {
                @unlink($file);
            }
        }
    }

    // Delete from DB
    $conn->query("DELETE FROM media WHERE section_id=$delete_id");
    $conn->query("DELETE FROM sections WHERE id=$delete_id");

    header('Location: dashboard.php?deleted=1');
    exit();
}

// ✅ FETCH SECTIONS - Order by display_order first, then id
$sections = $conn->query('SELECT * FROM sections ORDER BY display_order ASC, id ASC');

// ✅ COUNT TOTALS
$total_sections = ($res = $conn->query("SELECT COUNT(*) AS cnt FROM sections")) && ($row = $res->fetch_assoc()) ? $row['cnt'] : 0;
$total_images   = ($res = $conn->query("SELECT COUNT(*) AS cnt FROM media WHERE type='image'")) && ($row = $res->fetch_assoc()) ? $row['cnt'] : 0;
$total_videos   = ($res = $conn->query("SELECT COUNT(*) AS cnt FROM media WHERE type='video'")) && ($row = $res->fetch_assoc()) ? $row['cnt'] : 0;
$total_media    = ($res = $conn->query("SELECT COUNT(*) AS cnt FROM media")) && ($row = $res->fetch_assoc()) ? $row['cnt'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Mobile Responsive Table */
        @media screen and (max-width: 767px) {
            .responsive-table thead { display: none; }
            .responsive-table tbody, .responsive-table tr, .responsive-table td { display: block; width: 100%; }
            .responsive-table tr {
                margin-bottom: 1rem;
                border: 1px solid #dee2e6;
                border-radius: .5rem;
                padding: .5rem;
            }
            .responsive-table td {
                padding-left: 50%;
                position: relative;
                text-align: right;
                border: none;
                padding: 0.6rem 0;
            }
            .responsive-table td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                font-weight: bold;
                text-align: left;
            }
            .responsive-table td[data-label="Actions"] {
                padding-left: 0;
                text-align: center;
                padding-top: 1rem;
            }
            .responsive-table td[data-label="Actions"]:before {
                content: '';
            }
            .responsive-table td[data-label="Actions"] .btn {
                font-size: 1rem;
                padding: .4rem 1rem;
                margin: 0 0.2rem;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<?php
$admin_name = $_SESSION['admin_username'] ?? 'Admin';
include '../includes/admin_header.php';
?>
<main class="flex-fill">
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center mb-4">
        <div class="mb-3 mb-sm-0">
            <h1 class="fw-bold mb-1"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <div class="fs-5">Hi, <span class="fw-bold text-primary"><?= htmlspecialchars($admin_name); ?></span>!</div>
            <div class="text-muted">Manage your construction services and media content</div>
        </div>
        <a href="add_section.php" class="btn btn-primary btn-lg shadow-sm w-100 w-sm-auto d-flex align-items-center justify-content-center gap-2">
            <i class="fas fa-plus"></i> Add New Section
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-list fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0"><?= $total_sections; ?></h4>
                        <small>Total Sections</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-image fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0"><?= $total_images; ?></h4>
                        <small>Total Images</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-video fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0"><?= $total_videos; ?></h4>
                        <small>Total Videos</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card text-dark bg-warning shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-file-alt fa-2x me-3"></i>
                    <div>
                        <h4 class="mb-0"><?= $total_media; ?></h4>
                        <small>Total Media</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manage Sections Table -->
    <div class="card">
        <div class="card-header bg-white fw-bold fs-5"><i class="fas fa-cogs"></i> Manage Sections</div>
        <table class="table table-striped table-bordered align-middle mb-0 w-100 responsive-table">
            <thead class="table-primary">
                <tr>
                    <th>Order</th>
                    <th>Section Name</th>
                    <th>Description</th>
                    <th>Media Count</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($sections && $sections->num_rows > 0) {
                while ($section = $sections->fetch_assoc()) {
                    $sid = $section['id'];
                    $display_order = $section['display_order'];
                    $imgc = ($img = $conn->query("SELECT COUNT(*) as cnt FROM media WHERE section_id=$sid AND type='image'")) && ($row = $img->fetch_assoc()) ? $row['cnt'] : 0;
                    $vidc = ($vid = $conn->query("SELECT COUNT(*) as cnt FROM media WHERE section_id=$sid AND type='video'")) && ($row = $vid->fetch_assoc()) ? $row['cnt'] : 0;
                    $masterSet = ($master = $conn->query("SELECT COUNT(*) as cnt FROM media WHERE section_id=$sid AND featured=1")) && ($row = $master->fetch_assoc()) && $row['cnt'] > 0;

                    echo '<tr>';
                    echo '<td data-label="Order"><span class="badge bg-secondary">'.htmlspecialchars($display_order).'</span></td>';
                    echo '<td data-label="Section Name">'.htmlspecialchars($section['name']).'</td>';
                    echo '<td data-label="Description" class="text-truncate" style="max-width:100%;">'.htmlspecialchars(mb_strimwidth($section['description'],0,50,'...')).'</td>';
                    echo '<td data-label="Media Count">';
                    echo '<span class="badge bg-success"><i class="fas fa-image"></i> '.$imgc.'</span> ';
                    echo '<span class="badge bg-info"><i class="fas fa-video"></i> '.$vidc.'</span> ';
                    if ($masterSet) echo '<span class="badge bg-warning text-dark">Master Set</span>';
                    echo '</td>';
                    echo '<td data-label="Last Updated">'.htmlspecialchars($section['created_at']).'</td>';
                    echo '<td data-label="Actions">';
                    echo '<a href="edit_section.php?id='.$sid.'" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a> ';
                    echo '<form method="POST" class="d-inline" onsubmit="return confirm(\'Are you sure you want to delete this section?\');">';
                    echo '<input type="hidden" name="delete_section_id" value="'.htmlspecialchars($sid).'">';
                    echo '<button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i> Delete</button>';
                    echo '</form>';
                    echo '</td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6" class="text-center text-muted">No sections found.</td></tr>';
            }
            ?>
            </tbody>
        </table>
    </div>

</div>
</main>

<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
            