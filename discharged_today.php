<?php
session_start();
include('db.php');

// ✅ Allow only authorized users
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'doctor', 'nurse'])) {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

// ✅ Fetch patients discharged today
$query = "
    SELECT 
        id, full_name, ward, admission_date, discharge_date, status
    FROM patients
    WHERE DATE(discharge_date) = CURDATE()
    ORDER BY discharge_date DESC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Discharged Today - Toto Ward</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background: #f4f6f9;
}
header {
  background: #007bff;
  color: white;
  padding: 15px 25px;
  text-align: center;
  position: sticky;
  top: 0;
  z-index: 10;
}
header a {
  position: absolute;
  right: 20px;
  top: 15px;
  background: #dc3545;
  color: white;
  padding: 7px 14px;
  border-radius: 5px;
  text-decoration: none;
  font-size: 0.9rem;
  transition: 0.3s;
}
header a:hover { background: #c82333; }

.container {
  max-width: 1100px;
  margin: 30px auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

h2 {
  text-align: center;
  color: #007bff;
  margin-bottom: 20px;
}

.search-bar {
  text-align: right;
  margin-bottom: 15px;
}
.search-bar input {
  padding: 8px;
  border-radius: 5px;
  border: 1px solid #ddd;
  width: 250px;
}

table {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.95rem;
}
th, td {
  border: 1px solid #ddd;
  padding: 10px;
  text-align: left;
}
th {
  background: #007bff;
  color: white;
}
tr:nth-child(even) {
  background: #f9f9f9;
}
.status {
  padding: 5px 10px;
  border-radius: 5px;
  font-weight: 600;
  color: white;
}
.status.Discharged { background: #28a745; }
.status.Transferred { background: #17a2b8; }

.action-links a {
  text-decoration: none;
  padding: 6px 10px;
  border-radius: 5px;
  font-size: 0.85rem;
  color: white;
}
.view { background: #007bff; }
.edit { background: #ffc107; color: #333; }
.delete { background: #dc3545; }
.action-links a:hover { opacity: 0.8; }

footer {
  text-align: center;
  padding: 15px;
  color: #666;
  background: #f1f1f1;
  margin-top: 40px;
  font-size: 0.9rem;
}
</style>
<script>
// 🔍 Search filter
function searchPatients() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const rows = document.querySelectorAll("tbody tr");
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(input) ? "" : "none";
  });
}
</script>
</head>
<body>

<header>
  🏥 Patients Discharged Today
  <a href="../dashboards/<?php echo $_SESSION['role']; ?>_dashboard.php">Back</a>
</header>

<div class="container">
  <h2>Discharged Patients - <?php echo date('l, d M Y'); ?></h2>

  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search by name or ward..." onkeyup="searchPatients()">
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Patient Name</th>
        <th>Ward</th>
        <th>Admission Date</th>
        <th>Discharge Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['ward']); ?></td>
            <td><?php echo date('d M Y', strtotime($row['admission_date'])); ?></td>
            <td><?php echo date('d M Y H:i', strtotime($row['discharge_date'])); ?></td>
            <td><span class="status Discharged">Discharged</span></td>
            <td class="action-links">
              <a href="view_patient.php?id=<?php echo $row['id']; ?>" class="view">View</a>
              <a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
              <a href="delete_patient.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" style="text-align:center; color:#777;">No patients discharged today.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<footer>
  © <?php echo date('Y'); ?> Toto Ward | Daily Discharge Records
</footer>

</body>
</html>
