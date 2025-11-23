<?php
// Temporary debug helper - remove after use
session_start();
include('db.php');
header('Content-Type: text/plain');

echo "SESSION DUMP:\n";
var_export($_SESSION);

echo "\n\nCookies:\n";
var_export($_COOKIE);

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare('SELECT id, fullname, email, role FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
    echo "\n\nUser row from DB:\n";
    var_export($user);
} else {
    echo "\n\nNo user_id in session. You are not logged in.\n";
}

echo "\n\nQuick links:\n";
echo "- Dashboard: ../dashboard.php\n";
echo "- Admin dashboard: ../dashboards/admin_dashboard.php\n";
echo "- Acute ward: ../wards/acute.php\n";
?>