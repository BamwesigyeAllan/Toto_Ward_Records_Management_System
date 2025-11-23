<?php
session_start();
include("../backend/db.php");

// ✅ Restrict to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?error=Unauthorized access");
    exit();
}

// ✅ Handle Add Ward
if (isset($_POST['add_ward'])) {
    $ward_name = trim($_POST['ward_name']);
    $ward_type = trim($_POST['ward_type']);
    $capacity = intval($_POST['capacity']);

    if (!empty($ward_name) && !empty($ward_type)) {
        $stmt = $conn->prepare("INSERT INTO wards (ward_name, ward_type, capacity) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $ward_name, $ward_type, $capacity);
        $stmt->execute();
        $message = "✅ New ward added successfully!";
    } else {
        $message = "⚠️ Please fill all fields.";
    }
}

// ✅ Handle Delete Ward
if (isset($_GET['delete'])) {
    $ward_id = intval($_GET['delete']);
    $conn->query("DELETE FROM wards WHERE id = $ward_id");
    $message = "🗑️ Ward deleted successfully!";
}

// ✅ Fetch all wards
$result = $conn->query("SELECT * FROM wards ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Wards - MediCare EHR</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  background: #f9f9f9;
}
header {
  background: #1a73e8;
  color: white;
  text-align: center;
  padding: 15px;
}
.container {
  width: 90%;
  max-width: 1000px;
  margin: 20px auto;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 { text-align: center; color: #333; }
form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 25px;
}
input, select, button {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1em;
}
input, select { flex: 1; }
button {
  background: #1a73e8;
  color: white;
  border: none;
  cursor: pointer;
  transition: 0.3s;
}
button:hover { background: #155cb0; }
.message {
  text-align: center;
  padding: 10px;
  background: #e3f2fd;
  border-left: 5px solid #1a73e8;
  margin-bottom: 15px;
  border-radius: 8px;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border-bottom: 1px solid #ccc;
  text-align: left;
  padding: 10px;
}
th {
  background: #f1f1f1;
}
a.delete-btn {
  color: white;
  background: red;
  padding: 5px 10px;
  border-radius: 6px;
  text-decoration: none;
}
a.delete-btn:hover { background: darkred; }
footer {
  background: #0d47a1;
  color: white;
  text-align: center;
  padding: 10px 0;
  margin-top: 40px;
}
</style>
</head>
<body>
<header>
  <h1>🏥 MediCare EHR - Admin Panel</h1>
  <p>Manage Hospital Wards</p>
</header>

<div class="container">
  <h2>🧾 Manage Wards</h2>

  <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

  <!-- Add Ward Form -->
  <form method="POST">
    <input type="text" name="ward_name" placeholder="Ward Name (e.g., ICU, NICU)" required>
    <select name="ward_type" required>
      <option value="">Select Type</option>
      <option value="Critical Care">Critical Care</option>
      <option value="Pediatrics">Pediatrics</option>
      <option value="Maternity">Maternity</option>
      <option value="General">General</option>
      <option value="Surgical">Surgical</option>
    </select>
    <input type="number" name="capacity" placeholder="Capacity (beds)" min="1" required>
    <button type="submit" name="add_ward">➕ Add Ward</button>
  </form>

  <!-- Wards Table -->
  <table>
    <tr>
      <th>#</th>
      <th>Ward Name</th>
      <th>Type</th>
      <th>Capacity</th>
      <th>Action</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['ward_name']) ?></td>
          <td><?= htmlspecialchars($row['ward_type']) ?></td>
          <td><?= htmlspecialchars($row['capacity']) ?></td>
          <td><a class="delete-btn" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this ward?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5" style="text-align:center;">No wards found.</td></tr>
    <?php endif; ?>
  </table>
</div>

<footer>
  <p>&copy; 2025 MediCare EHR | All Rights Reserved</p>
</footer>
</body>
</html>
