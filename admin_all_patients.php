<?php
session_start();
include('../backend/db.php');

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Fetch all patients
$res = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Patients - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body { font-family: Arial; background-color: #f4f6f9; padding: 20px; }
h2 { text-align: center; color: #1a73e8; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; background: #fff; }
th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
th { background-color: #1a73e8; color: white; }
tr:nth-child(even) { background-color: #f2f2f2; }
a { text-decoration: none; color: #1a73e8; }
a:hover { text-decoration: underline; }
.status-admitted { color: green; font-weight: bold; }
.status-discharged { color: red; font-weight: bold; }
</style>
</head>
<body>

<h2>📋 All Patients</h2>

<table>
<tr>
  <th>ID</th>
  <th>Patient No</th>
  <th>Name</th>
  <th>Age</th>
  <th>Gender</th>
  <th>Ward</th>
  <th>Diagnosis</th>
  <th>Treatment Plan</th>
  <th>Doctor</th>
  <th>Nurse</th>
  <th>Admission Date</th>
  <th>Discharge Date</th>
  <th>Status</th>
  <th>Actions</th>
</tr>

<?php while($p = $res->fetch_assoc()): 
    $status = is_null($p['discharge_date']) ? 'Admitted' : 'Discharged';
    $status_class = is_null($p['discharge_date']) ? 'status-admitted' : 'status-discharged';
?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><?= htmlspecialchars($p['patient_no'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['full_name'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['age'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['gender'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['ward'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['diagnosis'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['treatment_plan'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['doctor_name'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['nurse_name'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['admission_date'] ?? '') ?></td>
  <td><?= htmlspecialchars($p['discharge_date'] ?? '-') ?></td>
  <td class="<?= $status_class ?>"><?= $status ?></td>
  <td>
      <?php if($status === 'Admitted'): ?>
      <a href="assign_treatment.php?id=<?= $p['id'] ?>">🩺 Assign Treatment</a> | 
      <a href="discharge.php?id=<?= $p['id'] ?>">🚪 Discharge</a>
      <?php else: ?>
      -
      <?php endif; ?>
  </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
