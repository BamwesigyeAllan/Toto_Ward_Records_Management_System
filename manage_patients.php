<?php
session_start();
include('../backend/db.php');

// ✅ Access control
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    die("<p style='color:red;'>Access denied: You do not have permission to view this page.</p>");
}

// Fetch all patients
$result = $conn->query("SELECT id, full_name, ward, unit, status, photo FROM patients ORDER BY ward ASC, id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Patients - Toto Ward</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #1976d2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #1976d2;
            color: white;
        }
        tr:hover {
            background: #f1f5fb;
        }
        img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        button {
            padding: 6px 10px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-size: 13px;
            transition: 0.3s;
        }
        .assign { background: #0078ff; }
        .assign:hover { background: #005fcc; }
        .discharge { background: #f44336; }
        .discharge:hover { background: #d32f2f; }
        .edit { background: #4caf50; }
        .edit:hover { background: #388e3c; }
    </style>
</head>
<body>

<h1>🩺 Manage Patients</h1>

<?php if ($result->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Photo</th>
            <th>Full Name</th>
            <th>Ward</th>
            <th>Unit</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($p = $result->fetch_assoc()): ?>
        <tr>
            <td>
                <?php
                $photo = !empty($p['photo']) ? $p['photo'] : 'default_user.png';
                ?>
                <img src="../uploads/<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="Patient Photo">
            </td>
            <td><?= htmlspecialchars($p['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['ward'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($p['status'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <button class="assign" onclick="window.location.href='assign_treatment.php?id=<?= intval($p['id']) ?>'">Assign Treatment</button>
                <button class="discharge" onclick="if(confirm('Are you sure to discharge?')) window.location.href='discharge.php?id=<?= intval($p['id']) ?>'">Discharge</button>
                <button class="edit" onclick="window.location.href='edit_patient.php?id=<?= intval($p['id']) ?>'">Edit</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center; color:#555;">No patients available.</p>
<?php endif; ?>

</body>
</html>
