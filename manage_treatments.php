<?php
session_start();
include('db.php');

// Only allow logged-in users (doctor or nurse)
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    echo "<p style='color:red; text-align:center;'>Access denied. Please log in as a doctor or nurse.</p>";
    exit;
}

// Fetch all patients with treatments
$sql = "SELECT * FROM patients WHERE treatment IS NOT NULL AND treatment != '' ORDER BY admission_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Treatments - Toto Ward</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 0;
}
header {
    background: #0078D7;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 22px;
    letter-spacing: 1px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
.container {
    width: 90%;
    margin: 30px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    padding: 20px;
}
h2 {
    color: #333;
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
th {
    background: #0078D7;
    color: white;
}
tr:hover {
    background-color: #f5f9ff;
}
.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}
.edit-btn {
    background-color: #28a745;
    color: white;
}
.delete-btn {
    background-color: #dc3545;
    color: white;
}
.add-btn {
    display: inline-block;
    background: #0078D7;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    margin-bottom: 10px;
}
.add-btn:hover, .edit-btn:hover, .delete-btn:hover {
    opacity: 0.85;
}
</style>
</head>
<body>

<header>
    <i class="fa-solid fa-notes-medical"></i> Manage Treatments - Toto Ward
</header>

<div class="container">
    <a href="add_treatment.php" class="add-btn"><i class="fa fa-plus"></i> Add New Treatment</a>
    <h2>Patient Treatments</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Patient No</th>
            <th>Full Name</th>
            <th>Ward</th>
            <th>Diagnosis</th>
            <th>Treatment</th>
            <th>Doctor</th>
            <th>Nurse</th>
            <th>Status</th>
            <th>Admission Date</th>
            <th>Actions</th>
        </tr>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['patient_no'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['full_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['ward'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['diagnosis'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['treatment'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['doctor_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['nurse_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['status'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['admission_date'] ?? '') ?></td>
                    <td>
                        <a href="edit_treatment.php?id=<?= $row['id'] ?>" class="btn edit-btn"><i class="fa fa-edit"></i> Edit</a>
                        <a href="delete_treatment.php?id=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this treatment?');"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="11" style="text-align:center; color:#999;">No treatments found today.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
