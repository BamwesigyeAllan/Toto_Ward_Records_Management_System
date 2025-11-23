<?php
include("db.php");

if (isset($_POST['register'])) {
    // Basic sanitization
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password_input = isset($_POST['password']) ? $_POST['password'] : '';

    if ($fullname === '' || $email === '' || $password_input === '') {
        echo "<script>alert('Please fill all fields'); window.location.href='../signup.php';</script>";
        exit;
    }

    $password = password_hash($password_input, PASSWORD_DEFAULT);

    // Use prepared statement to avoid SQL injection and catch duplicate key errors
    $stmt = $conn->prepare('INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)');
    if (!$stmt) {
        echo "<script>alert('Database error (prepare)'); window.location.href='../signup.php';</script>";
        exit;
    }
    $role = 'patient';
    $stmt->bind_param('ssss', $fullname, $email, $password, $role);

    try {
        $ok = $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        // Duplicate entry error code is 1062 in MySQL
        if ($e->getCode() == 1062) {
            echo "<script>alert('Error: Email already exists. Please use another email or login.'); window.location.href='../signup.php';</script>";
            exit;
        }
        echo "<script>alert('Database error: " . htmlspecialchars($e->getMessage()) . "'); window.location.href='../signup.php';</script>";
        exit;
    }

    if ($ok) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Registration failed. Please try again.'); window.location.href='../signup.php';</script>";
    }
}
?>
