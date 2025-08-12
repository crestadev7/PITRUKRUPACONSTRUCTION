<?php
session_start();
$timeout = 20 * 60;
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (isset($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > $timeout)) {
        session_unset();
        session_destroy();
        header('Location: login.php?timeout=1');
        exit;
    } else {
        $_SESSION['admin_last_active'] = time();
        header('Location: dashboard.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>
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
</html>
