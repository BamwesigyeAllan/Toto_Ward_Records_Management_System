<?php
session_start();
include('db.php');

// ✅ Only admin can create users
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // ✅ Validate fields
    if ($fullname === '' || $email === '' || $role === '' || $password === '') {
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Please fill in all fields'));
        exit;
    }

    // ✅ Allow only known roles
    $allowed = ['doctor', 'nurse', 'admin'];
    if (!in_array($role, $allowed)) {
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Invalid role'));
        exit;
    }

    // ❌ NO HASHING — store password exactly as entered
    $stmt = $conn->prepare('INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)');
    if (!$stmt) {
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Database error: prepare failed'));
        exit;
    }

    $stmt->bind_param('ssss', $fullname, $email, $password, $role);

    try {
        $ok = $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Email already exists'));
            exit;
        }
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Database error: ' . $e->getMessage()));
        exit;
    }

    if ($ok) {
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('User created successfully'));
        exit;
    } else {
        header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('Failed to create user'));
        exit;
    }
}

// fallback redirect
header('Location: ../dashboards/admin_manage_users.php');
exit;
?>
