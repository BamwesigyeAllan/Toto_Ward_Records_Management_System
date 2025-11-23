session_start();
<?php
session_start();
// include DB using correct relative path
include(__DIR__ . '/../backend/db.php');

// check login
if (!isset($_SESSION['role'])) {
    header('Location: ../index.php');
    exit();
}

// Fetch patients for this ward (try common variants)
$result = null;
if (isset($conn)) {
    $result = mysqli_query($conn, "SELECT * FROM patients WHERE ward='high_dependence' OR ward='High Dependence' OR ward='High_dependence'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Critical Ward</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body{font-family:Arial,sans-serif;background:#f9f9f9;margin:20px;}
h1{text-align:center;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
table,th,td{border:1px solid #ddd;padding:8px;text-align:left;}
th{background:#1a73e8;color:white;}
form{margin-top:30px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
input,select{width:100%;padding:10px;margin:5px 0;}
button{background:#1a73e8;color:white;padding:10px;border:none;border-radius:6px;cursor:pointer;}
button:hover{background:#0b59d0;}
</style>
</head>
<body>
<h1>High Dependence Unit</h1>

<table>
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Age</th>
<th>Gender</th>
<th>Disease</th>
<th>Doctor</th>
<th>Date Admitted</th>
</tr>
<?php if ($result): while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<?php
    $name = $row['fullname'] ?? $row['full_name'] ?? $row['name'] ?? '';
    $age = $row['age'] ?? '';
    $gender = $row['gender'] ?? '';
    $disease = $row['disease'] ?? $row['diagnosis'] ?? '';
    $doctor = $row['doctor_assigned'] ?? $row['doctor_name'] ?? '';
    $admission = $row['admission_date'] ?? $row['date_admitted'] ?? '';
?>
<td><?= htmlspecialchars($row['id']) ?></td>
<td><?= htmlspecialchars($name) ?></td>
<td><?= htmlspecialchars($age) ?></td>
<td><?= htmlspecialchars($gender) ?></td>
<td><?= htmlspecialchars($disease) ?></td>
<td><?= htmlspecialchars($doctor) ?></td>
<td><?= htmlspecialchars($admission) ?></td>
</tr>
<?php endwhile; else: ?>
    <tr><td colspan="7">No patients found or database connection error.</td></tr>
<?php endif; ?>
</table>

<h2>Add New Patient</h2>
<form method="POST" action="../backend/add_patient.php">
    <input type="hidden" name="ward" value="high_dependence">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <select name="gender" required>
        <option>Male</option>
        <option>Female</option>
    </select>
    <input type="text" name="disease" placeholder="Disease" required>
    <input type="text" name="doctor_assigned" placeholder="Doctor Assigned" required>
    <button type="submit">➕ Add Patient</button>
</form>

<p><a href="../dashboards/admin_dashboard.php">← Back to Dashboard</a></p>
</body>
</html>
