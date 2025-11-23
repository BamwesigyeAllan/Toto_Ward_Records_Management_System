<?php
include("backend/db.php");

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $query = "SELECT * FROM users WHERE reset_token='$token'";
    $result = $conn->query($query);
    if ($result->num_rows == 0) {
        echo "<script>alert('Invalid or expired reset link.'); window.location.href='index.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No token provided.'); window.location.href='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password - Toto Ward</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="form-container">
    <h2>Reset Password</h2>
    <form action="backend/reset_password.php" method="POST">
      <input type="hidden" name="token" value="<?php echo $token; ?>">
      <input type="password" name="new_password" placeholder="Enter new password" required><br>
      <button type="submit" name="update_password">Update Password</button>
    </form>
  </div>
</body>
</html>
