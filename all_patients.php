<?php
session_start();
include('db.php');

// ✅ Allow only logged-in users
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'doctor', 'nurse'])) {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

// ✅ Fetch all patients
$query = "SELECT * FROM patients ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Patients - Toto Ward</title>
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
.status.Admitted { background: #28a745; }
.status.In\ Ward { background: #17a2b8; }
.status.Discharged { background: #ffc107; color: #333; }
.status.Deleted { background: #dc3545; }
.status.Pending { background: #6c757d; }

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
// 🔍 Filter patients dynamically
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
  🧾 All Patients
  <a href="../dashboards/<?php echo $_SESSION['role']; ?>_dashboard.php">Back</a>
</header>

<div class="container">
  <h2>All Registered Patients</h2>

  <div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search by name, ward, or status..." onkeyup="searchPatients()">
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Patient No</th>
        <th>Full Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Ward</th>
        <th>Status</th>
        <th>Admission Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td><?php echo htmlspecialchars($row['patient_no'] ?? 'N/A'); ?></td>
          <td><?php echo htmlspecialchars($row['fullname'] ?? $row['full_name'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($row['age'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($row['gender'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($row['ward'] ?? ''); ?></td>
          <td>
            <?php 
              $status = htmlspecialchars($row['status'] ?? 'Pending');
              echo "<span class='status $status'>$status</span>";
            ?>
          </td>
          <td><?php echo htmlspecialchars($row['admission_date'] ?? $row['date_admitted'] ?? ''); ?></td>
          <td>
            <a href="view_patient.php?id=<?php echo $row['id']; ?>" 
               style="background:#007bff;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;">View</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<footer>
  © <?php echo date('Y'); ?> Toto Ward | Patient Management System
</footer>

</body>
</html>
