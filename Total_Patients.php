<?php
session_start();
include('../backend/db.php');

// ✅ Access control for doctors & nurses
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor','nurse'])) {
    echo "<p style='color:red;'>Access denied: you do not have permission to view this page.</p>";
    exit;
}

// Fetch counts for dashboard cards
$totalRes = $conn->query("SELECT COUNT(*) AS total FROM patients");
$total = $totalRes->fetch_assoc()['total'];

$admittedRes = $conn->query("SELECT COUNT(*) AS admitted FROM patients WHERE status='Admitted'");
$admitted = $admittedRes->fetch_assoc()['admitted'];

$dischargedRes = $conn->query("SELECT COUNT(*) AS discharged FROM patients WHERE status='Discharged'");
$discharged = $dischargedRes->fetch_assoc()['discharged'];

$criticalRes = $conn->query("SELECT COUNT(*) AS critical FROM patients WHERE ward='Critical'");
$critical = $criticalRes->fetch_assoc()['critical'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Total Patients - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f7ff;
    margin: 0;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #2b67f6;
    margin-bottom: 30px;
}
.dashboard {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}
.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    text-align: center;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
.card h2 {
    font-size: 36px;
    margin: 0;
    color: #2b67f6;
}
.card p {
    margin-top: 10px;
    font-size: 16px;
    color: #666;
}
</style>
</head>
<body>

<h1>📊 Patient Dashboard</h1>

<div class="dashboard">
    <div class="card" onclick="window.location.href='patient_list.php?filter=all'">
        <h2><?= $total ?></h2>
        <p>Total Patients</p>
    </div>
    <div class="card" onclick="window.location.href='patient_list.php?filter=admitted'">
        <h2><?= $admitted ?></h2>
        <p>Admitted</p>
    </div>
    <div class="card" onclick="window.location.href='patient_list.php?filter=discharged'">
        <h2><?= $discharged ?></h2>
        <p>Discharged</p>
    </div>
    <div class="card" onclick="window.location.href='patient_list.php?filter=critical'">
        <h2><?= $critical ?></h2>
        <p>Critical Ward</p>
    </div>
</div>

</body>
</html>
