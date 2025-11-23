<?php
session_start();
include('../backend/db.php');

// Only allow doctor, nurse, or admin
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor','nurse','admin'])) {
    header('Location: ../index.php');
    exit;
}

// Fetch all patients grouped by ward
$res = $conn->query("SELECT * FROM patients ORDER BY ward, id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ward Reports - Toto Ward</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500&family=Roboto&display=swap" rel="stylesheet">
<style>
body {
    margin:0;
    padding:0;
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #c3f0f2, #f8e1f4);
}
.container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    animation: fadeIn 1s ease;
}
@keyframes fadeIn { from {opacity:0; transform: translateY(-20px);} to {opacity:1; transform: translateY(0);} }

h1 {
    font-family: 'Baloo 2', cursive;
    color: #1a73e8;
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 16px;
}

table thead tr {
    background: #1a73e8;
    color: #fff;
    text-align: left;
}

table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    transition: background 0.3s;
}

table tr:hover {
    background: rgba(26,115,232,0.1);
}

.status {
    padding: 4px 10px;
    border-radius: 12px;
    color: #fff;
    font-weight: bold;
    display: inline-block;
    font-size: 14px;
}
.status-admitted { background: #28a745; }
.status-inward { background: #ffc107; }
.status-discharged { background: #dc3545; }

/* Search input */
#search {
    width: 100%;
    padding: 10px 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    font-size: 16px;
    transition: 0.3s;
}
#search:focus {
    border-color: #1a73e8;
    box-shadow: 0 0 8px rgba(26,115,232,0.3);
}

/* Responsive */
@media(max-width: 768px) {
    table th, table td { padding: 8px; font-size: 14px; }
    h1 { font-size: 24px; }
}
</style>
</head>
<body>

<div class="container">
    <h1>Ward Reports</h1>

    <input type="text" id="search" placeholder="Search patients by name, ward or diagnosis...">

    <table id="patientsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient No</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Ward</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while($p = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['patient_no'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['full_name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['age'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['gender'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['ward'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['diagnosis'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['treatment_plan'] ?? '-') ?></td>
                <td>
                    <?php
                        $status = $p['discharge_date'] ? 'discharged' : 'admitted';
                        $class = $status=='admitted' ? 'status-admitted' : 'status-discharged';
                        echo '<span class="status '.$class.'">'.ucfirst($status).'</span>';
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
// Search filter
document.getElementById('search').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#patientsTable tbody tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>
