<?php
session_start();
include("db.php");

// ✅ Access control
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_role = $_SESSION['role'] ?? 'guest';
if (!in_array($user_role, ['doctor', 'nurse', 'admin'])) {
    header("Location: ../index.php?error=unauthorized");
    exit();
}

// ✅ Search/filter
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'all';

// ✅ Build query safely
$query = "SELECT id, full_name, gender, ward, admission_date, discharge_date FROM patients";
if (!empty($search)) {
    $search_escaped = $conn->real_escape_string($search);
    $query .= " WHERE full_name LIKE '%$search_escaped%'";
}

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Files - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* 🌈 Modern Clean UI */
body {
  margin: 0;
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
  color: #333;
}
header {
  background: linear-gradient(90deg, #1976d2, #42a5f5);
  color: white;
  text-align: center;
  padding: 25px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
  animation: fadeSlide 0.8s ease-in-out;
}
@keyframes fadeSlide {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
header h1 {
  margin: 0;
  font-size: 28px;
}
.container {
  width: 90%;
  max-width: 1100px;
  background: white;
  margin: 40px auto;
  border-radius: 12px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.1);
  padding: 20px;
  animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
.search-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.search-bar input {
  padding: 10px;
  width: 70%;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1em;
  transition: 0.3s;
}
.search-bar input:focus {
  border-color: #1976d2;
  box-shadow: 0 0 5px #1976d2;
}
.search-bar button {
  background: #1976d2;
  border: none;
  color: white;
  padding: 10px 15px;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}
.search-bar button:hover {
  background: #0d47a1;
}
table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}
th, td {
  border-bottom: 1px solid #ddd;
  padding: 12px;
}
th {
  background: #f5f5f5;
}
tr {
  transition: 0.3s ease;
}
tr:hover {
  background-color: #e3f2fd;
  transform: scale(1.01);
}
.actions a, .actions form button {
  text-decoration: none;
  padding: 6px 12px;
  margin: 2px;
  border-radius: 6px;
  font-size: 14px;
  border: none;
  transition: 0.3s;
}
.view-btn { background: #1976d2; color: white; }
.download-btn { background: #43a047; color: white; }
.delete-btn { background: #e53935; color: white; }
.view-btn:hover { background: #0d47a1; transform: scale(1.05); }
.download-btn:hover { background: #2e7d32; transform: scale(1.05); }
.delete-btn:hover { background: #b71c1c; transform: scale(1.05); }
footer {
  text-align: center;
  padding: 15px;
  color: #555;
  background: #f5f5f5;
  margin-top: 40px;
  border-top: 1px solid #ddd;
}
</style>
</head>
<body>

<header>
  <h1>📂 Patient Files - Toto Ward</h1>
  <p>Manage and view patient medical records</p>
</header>

<div class="container">
  <form class="search-bar" method="GET">
    <input type="text" name="search" placeholder="Search by patient name..." 
           value="<?= htmlspecialchars($search) ?>">
    <button type="submit">🔍 Search</button>
  </form>

  <table>
    <tr>
      <th>ID</th>
      <th>Full Name</th>
      <th>Gender</th>
      <th>Ward</th>
      <th>Admission</th>
      <th>Discharge</th>
      <th>Actions</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['id']) ?></td>
          <td><?= htmlspecialchars($row['full_name'] ?? 'Unknown') ?></td>
          <td><?= htmlspecialchars($row['gender'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['ward'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['admission_date'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['discharge_date'] ?? '-') ?></td>
          <td class="actions">
            <a href="view_patient.php?id=<?= $row['id'] ?>" class="view-btn">View</a>
            <a href="download_file.php?id=<?= $row['id'] ?>" class="download-btn">Download</a>
            <form action="delete_patient.php" method="POST" style="display:inline;">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this patient record?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="7" style="text-align:center;">No patient files found.</td></tr>
    <?php endif; ?>
  </table>
</div>

<footer>
  &copy; <?= date('Y'); ?> Toto Ward | Patient Records System
</footer>

</body>
</html>
