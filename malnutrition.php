<?php
session_start();

// include DB using correct relative path from this file (wards/)
include(__DIR__ . '/../backend/db.php');

// check login
if (!isset($_SESSION['role'])) {
    header('Location: ../index.php');
    exit();
}

// Fetch all patients in this ward
$result = null;
if (isset($conn)) {
    // Fetch only patients from the Malnutrition ward
    $result = mysqli_query($conn, "SELECT * FROM patients WHERE ward='malnutrition'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Malnutrition Ward</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    margin: 20px;
}
h1 {
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
table, th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
th {
    background: #1a73e8;
    color: white;
}
form {
    margin-top: 30px;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
input, select {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
}
button {
    background: #1a73e8;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #0b59d0;
}
</style>
</head>
<body>
<h1>Malnutrition Ward</h1>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Disease</th>
    <th>Date Admitted</th>
</tr>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <?php
            $name = $row['fullname'] ?? $row['full_name'] ?? $row['name'] ?? '';
            $age = $row['age'] ?? '';
            $gender = $row['gender'] ?? '';
            $disease = $row['disease'] ?? $row['diagnosis'] ?? '';
            $admission = $row['admission_date'] ?? $row['date_admitted'] ?? '';
        ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($name) ?></td>
            <td><?= htmlspecialchars($age) ?></td>
            <td><?= htmlspecialchars($gender) ?></td>
            <td><?= htmlspecialchars($disease) ?></td>
            <td><?= htmlspecialchars($admission) ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="6">No patients found or database connection error.</td></tr>
<?php endif; ?>
</table>

<h2>Add New Patient</h2>
<form method="POST" action="../backend/add_patient.php">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>
    <input type="text" name="disease" placeholder="Diagnosis" required>
    <input type="text" name="doctor_assigned" placeholder="Doctor Assigned" required>
    <input type="hidden" name="ward" value="malnutrition">
    <button type="submit" name="add_patient">➕ Add Patient</button>
</form>

<p><a href="../dashboards/admin_dashboard.php">← Back to Dashboard</a></p>
</body>
</html>
