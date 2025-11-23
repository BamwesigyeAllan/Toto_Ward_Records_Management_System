<?php
session_start();
include("db.php"); // database connection

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Check for empty fields
    if (empty($email) || empty($password)) {
        header("Location: ../index.php?error=Please fill in all fields");
        exit();
    }

    // Fetch user data
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Compare password directly (no hashing yet)
        if ($user['password'] === $password) {
            // Create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // Log login attempt
            $log = sprintf(
                "[%s] LOGIN: user_id=%s email=%s role=%s -> SESSION=%s\n",
                date('Y-m-d H:i:s'),
                $user['id'] ?? 'N/A',
                $user['email'] ?? 'N/A',
                $user['role'] ?? 'N/A',
                json_encode($_SESSION)
            );
            @file_put_contents(__DIR__ . '/login_debug.log', $log, FILE_APPEND);

            // ✅ Redirect based on role
            switch(strtolower($user['role'])) {
                case 'admin':
                    header("Location: ../dashboards/admin_dashboard.php");
                    break;
                case 'doctor':
                    header("Location: ../dashboards/doctor_dashboard.php");
                    break;
                case 'nurse':
                    header("Location: ../dashboards/nurse_dashboard.php");
                    break;
                default:
                    // Fallback if role is unknown
                    header("Location: ../index.php?error=Unauthorized role");
                    break;
            }
            exit();

        } else {
            header("Location: ../index.php?error=Incorrect password");
            exit();
        }
    } else {
        header("Location: ../index.php?error=User not found");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
