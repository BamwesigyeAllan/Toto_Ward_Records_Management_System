<?php
include('session.php');
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: ../dashboards/admin_manage_users.php?error=' . urlencode('User ID missing'));
    exit;
}

$id = intval($_GET['id']);

// Prevent admin from deleting themselves
if ($id == $_SESSION['user_id']) {
    header('Location: ../dashboards/admin_manage_users.php?error=' . urlencode('You cannot delete your own account.'));
    exit;
}

// Delete user
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('User deleted successfully'));
exit;
?>
