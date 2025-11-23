<?php
session_start();
include('../backend/db.php');

// Only allow doctors or nurses
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    header('Location: ../index.php');
    exit;
}

// Fetch patients who are not discharged
$result = $conn->query("SELECT id, full_name, status FROM patients WHERE status != 'Discharged' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Queue</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #eee; }
        a.button { background: #1a73e8; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; }
        a.button:hover { background: #155ab6; }
        .msg { color: green; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Patient Queue</h1>

    <?php if (isset($_GET['msg'])): ?>
        <p class="msg"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($patient = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($patient['id']) ?></td>
                        <td><?= htmlspecialchars($patient['full_name']) ?></td>
                        <td><?= htmlspecialchars($patient['status']) ?></td>
                        <td>
                            <a class="button" href="discharge.php?id=<?= $patient['id'] ?>" onclick="return confirm('Are you sure you want to discharge this patient?')">Discharge</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">No patients in the queue</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
