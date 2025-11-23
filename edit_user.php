<?php
include('session.php');
include('db.php');

// Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: ../dashboards/admin_manage_users.php?error=' . urlencode('No user selected'));
    exit;
}

$id = intval($_GET['id']);

// Fetch user details
$stmt = $conn->prepare("SELECT id, fullname, email, role FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Handle update form
if (isset($_POST['update'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $update = $conn->prepare("UPDATE users SET fullname=?, email=?, role=? WHERE id=?");
    $update->bind_param("sssi", $fullname, $email, $role, $id);
    $update->execute();

    header('Location: ../dashboards/admin_manage_users.php?msg=' . urlencode('User updated successfully'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User - Toto Ward</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      padding: 40px;
    }
    .container {
      background: white;
      width: 400px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    h2 {
      color: #0056b3;
      text-align: center;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    input, select, button {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    button {
      background: #007bff;
      color: white;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }
    a {
      display: block;
      text-align: center;
      margin-top: 10px;
      color: #007bff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit User</h2>
    <form method="POST">
      <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
      <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
      <select name="role" required>
        <option value="doctor" <?php if($user['role']=='doctor') echo 'selected'; ?>>Doctor</option>
        <option value="nurse" <?php if($user['role']=='nurse') echo 'selected'; ?>>Nurse</option>
        <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
      </select>
      <button type="submit" name="update">Update</button>
    </form>
    <a href="../dashboards/admin_manage_users.php">← Back</a>
  </div>
</body>
</html>
