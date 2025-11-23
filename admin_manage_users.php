<?php
include('../backend/session.php');
include('../backend/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

// Fetch users
$users = [];
$res = $conn->query('SELECT id, fullname, email, role FROM users ORDER BY role, fullname');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Users - Toto Ward</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    header {
      background: #0056b3;
      color: white;
      padding: 20px;
      text-align: center;
      font-size: 1.5rem;
      letter-spacing: 1px;
    }

    .container {
      width: 90%;
      max-width: 1100px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .back-link {
      display: inline-block;
      margin-bottom: 15px;
      text-decoration: none;
      background: #0056b3;
      color: white;
      padding: 8px 15px;
      border-radius: 6px;
      font-size: 0.9rem;
    }
    .back-link:hover {
      background: #003d80;
    }

    h2 {
      border-left: 5px solid #0056b3;
      padding-left: 10px;
      color: #333;
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-top: 10px;
      margin-bottom: 30px;
    }

    form input, form select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 0.95rem;
    }

    form button {
      grid-column: span 2;
      background: #28a745;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1rem;
    }

    form button:hover {
      background: #218838;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      padding: 12px 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #0056b3;
      color: white;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:hover {
      background: #f1f7ff;
    }

    .actions button {
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 0.9rem;
    }

    .edit-btn {
      background: #ffc107;
      color: black;
    }
    .edit-btn:hover {
      background: #e0a800;
    }

    .delete-btn {
      background: #dc3545;
      color: white;
    }
    .delete-btn:hover {
      background: #b02a37;
    }

    @media(max-width: 768px) {
      form {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <header>🩺 Admin - Manage Users</header>
  <div class="container">
    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>

    <h2>Create Staff Account</h2>
    <form action="../backend/create_user.php" method="POST">
      <input type="text" name="fullname" placeholder="Full name" required>
      <input type="email" name="email" placeholder="Email" required>
      <select name="role" required>
        <option value="">Select Role</option>
        <option value="doctor">Doctor</option>
        <option value="health_worker">Health Worker</option>
        <option value="nurse">Nurse</option>
        <option value="admin">Admin</option>
      </select>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="create">Create User</button>
    </form>

    <h2>Existing Users</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Fullname</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['fullname']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['role']); ?></td>
        <td class="actions">
          <button class="edit-btn" onclick="editUser(<?php echo $u['id']; ?>)">Edit</button>
          <button class="delete-btn" onclick="deleteUser(<?php echo $u['id']; ?>)">Delete</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <script>
    function editUser(id) {
      window.location.href = '../backend/edit_user.php?id=' + id;
    }

    function deleteUser(id) {
      if (confirm('Are you sure you want to delete this user?')) {
        window.location.href = '../backend/delete_user.php?id=' + id;
      }
    }
  </script>
</body>
</html>
