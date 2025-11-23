<?php
session_start();
include(__DIR__ . '/../backend/db.php');

if (!isset($_SESSION['role'])) {
    header('Location: ../index.php');
    exit();
}

$wardName = 'critical';
$patients = [];
$errorMsg = '';

if (isset($conn)) {
    $stmt = $conn->prepare("SELECT * FROM patients WHERE ward = ?");
    $stmt->bind_param("s", $wardName);
    if ($stmt->execute()) {
        $patients = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $errorMsg = "Failed to fetch patients.";
    }
} else {
    $errorMsg = "Database connection not established.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= ucfirst($wardName) ?> Ward - Toto Ward</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
/* Base Styles */
body { font-family: 'Segoe UI', sans-serif; background: #f8f4f4; margin: 0; padding: 20px; }
header, h1, h2, h3 { text-align: center; color: #c0392b; animation: fadeIn 1s ease-in; }
.error { color: red; text-align: center; margin-bottom: 20px; animation: fadeIn 1s ease-in; }

/* Table */
table { width: 100%; border-collapse: collapse; margin: 20px 0; animation: fadeIn 1s ease-in; }
th, td { padding: 12px; border: 1px solid #ddd; text-align: left; transition: background 0.3s, transform 0.2s; }
th { background: #c0392b; color: white; }
tr:nth-child(even) { background: #f9f0f0; }
tr:hover { background: #fddede; transform: scale(1.01); cursor: pointer; }

/* Buttons */
button, .btn { background: #c0392b; color: white; padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; transition: 0.3s; }
button:hover, .btn:hover { background: #8e1f1f; transform: scale(1.05); }

/* Form */
form { max-width: 600px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); animation: fadeIn 1s ease-in; }
input, select { width: 100%; padding: 10px; margin: 5px 0; border-radius: 5px; border: 1px solid #ccc; }
input:focus, select:focus { border-color: #c0392b; outline: none; transition: border-color 0.3s; }

/* Animations */
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
<script>
// Confirm delete action
function deletePatient(id) {
    if (confirm("Are you sure you want to delete this patient?")) {
        window.location.href = `../backend/delete_patient.php?id=${id}`;
    }
}
</script>
</head>
<body>

<header>
  <h1>🩺 Critical Ward</h1>
</header>

<?php if ($errorMsg): ?>
<div class="error"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<form method="POST" action="../backend/add_patient.php">
    <h3>Add New Patient</h3>
    <input type="hidden" name="ward" value="<?= htmlspecialchars($wardName) ?>">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" min="0" required>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
    <input type="text" name="disease" placeholder="Disease" required>
    <input type="text" name="doctor_assigned" placeholder="Doctor Assigned" required>
    <button type="submit">➕ Add Patient</button>
</form>

<h3>Current Patients</h3>
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Doctor</th>
<th>Admission</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (!empty($patients)): ?>
    <?php foreach ($patients as $row): ?>
        <?php
            $name = $row['fullname'] ?? $row['full_name'] ?? $row['name'] ?? '';
            $age = $row['age'] ?? '';
            $gender = $row['gender'] ?? '';
            $disease = $row['disease'] ?? $row['diagnosis'] ?? '';
            $doctor = $row['doctor_assigned'] ?? $row['doctor_name'] ?? '';
            $admission = $row['admission_date'] ?? $row['date_admitted'] ?? '';
        ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($name) ?></td>
            <td><?= htmlspecialchars($age) ?></td>
            <td><?= htmlspecialchars($gender) ?></td>
            <td><?= htmlspecialchars($disease) ?></td>
            <td><?= htmlspecialchars($doctor) ?></td>
            <td><?= htmlspecialchars($admission) ?></td>
            <td>
                <button class="btn" onclick="window.location.href='assign_treatment.php?id=<?= $row['id'] ?>'">🩹 Assign Treatment</button>
                <button class="btn" style="background:#e53935;" onclick="deletePatient(<?= $row['id'] ?>)">🗑 Delete</button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="8" style="text-align:center;">No patients found in this ward.</td></tr>
<?php endif; ?>
</tbody>
</table>

<p style="text-align:center;"><a href="../dashboards/admin_dashboard.php">← Back to Dashboard</a></p>

</body>
</html>
