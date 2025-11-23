<?php
include("../backend/db.php");
session_start();

// ✅ Ensure user is nurse
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'nurse') {
  header("Location: ../index.php");
  exit();
}

$nurse_id = $_SESSION['user_id'];

// ✅ Get the nurse’s ward
$ward_query = $conn->query("SELECT ward FROM nurses WHERE user_id='$nurse_id'");
$ward = ($ward_query && $ward_query->num_rows > 0)
  ? $ward_query->fetch_assoc()['ward']
  : 'Unknown';

// ✅ Fetch patients still admitted in this ward
$sql = "SELECT 
          id, 
          full_name, 
          age, 
          gender, 
          diagnosis, 
          treatment, 
          doctor_name, 
          nurse_name, 
          admission_date, 
          discharge_date 
        FROM patients 
        WHERE ward='$ward' AND discharge_date IS NULL 
        ORDER BY admission_date DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patients in <?= htmlspecialchars($ward) ?> - Nurse Dashboard</title>
<link rel="stylesheet" href="../styles/nurse.css">
<style>
body { font-family: Arial; background:#f9f9f9; padding:20px; }
h2 { text-align:center; color:#1a73e8; }
table { width:100%; border-collapse:collapse; margin-top:20px; background:white; }
th, td { border:1px solid #ddd; padding:10px; text-align:left; }
th { background:#1a73e8; color:white; }
tr:hover { background:#f1f1f1; }
.back-btn {
  display:inline-block; margin-top:15px; background:#1a73e8; color:white;
  padding:10px 15px; border-radius:6px; text-decoration:none;
}
</style>
</head>
<body>
<h2>🏥 Patients in <?= htmlspecialchars($ward) ?> Ward</h2>

<a href="nurse_dashboard.php" class="back-btn">← Back to Dashboard</a>

<table>
  <tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Diagnosis</th>
    <th>Treatment</th>
    <th>Doctor</th>
    <th>Nurse</th>
    <th>Admission Date</th>
  </tr>
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['full_name']) ?></td>
        <td><?= htmlspecialchars($row['age']) ?></td>
        <td><?= htmlspecialchars($row['gender']) ?></td>
        <td><?= htmlspecialchars($row['diagnosis']) ?></td>
        <td><?= htmlspecialchars($row['treatment']) ?></td>
        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
        <td><?= htmlspecialchars($row['nurse_name']) ?></td>
        <td><?= htmlspecialchars($row['admission_date']) ?></td>
      </tr>
    <?php } ?>
  <?php else: ?>
    <tr><td colspan="9" style="text-align:center;">No patients currently in this ward.</td></tr>
  <?php endif; ?>
</table>
</body>
</html>
