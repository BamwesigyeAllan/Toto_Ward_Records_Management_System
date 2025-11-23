<?php
include("db.php");

if (isset($_POST['reset'])) {
    $email = $_POST['email'];

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $token = bin2hex(random_bytes(50)); // unique token
        $conn->query("UPDATE users SET reset_token='$token' WHERE email='$email'");

        // Email content
        $subject = "Toto Ward Password Reset";
        $message = "Hello,\n\nClick the link below to reset your password:\n";
        $message .= "http://localhost/TotoWard/reset_password.php?token=" . $token;
        $headers = "From: totoward@hospital.com";

        // Send mail (make sure mail() works in your server setup)
        if (mail($email, $subject, $message, $headers)) {
            echo "<script>alert('A reset link has been sent to your email.'); window.location.href='../index.php';</script>";
        } else {
            echo "<script>alert('Unable to send email.'); window.location.href='../forgot.php';</script>";
        }
    } else {
        echo "<script>alert('Email not found.'); window.location.href='../forgot.php';</script>";
    }
}
?>
