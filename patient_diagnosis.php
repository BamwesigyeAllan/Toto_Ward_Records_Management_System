<?php
session_start();
include("db.php");

// ✅ Access control
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    die("❌ Access denied.");
}

// Fetch patients with diagnosis/treatment info
$query = "SELECT id, full_name, age, gender, ward, diagnosis, treatment_plan, status, photo FROM patients ORDER BY ward ASC, id ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Diagnosis - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f3f6ff, #ffffff);
        margin: 0;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #2b67f6;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-radius: 12px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 15px;
    }

    th {
        background: #2b67f6;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    tr:hover {
        background: #f1f5ff;
    }

    img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #2b67f6;
    }

    a.button {
        background: #2b67f6;
        color: white;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.3s;
    }

    a.button:hover {
        background: #184bcc;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #666;
    }
</style>
</head>
<body>

<h1>🩺 Patient Diagnosis Records</h1>

<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Ward</th>
                <th>Status</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($patient = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if (!empty($patient['photo'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($patient['photo']) ?>" alt="Photo">
                        <?php else: ?>
                            <img src="../assets/default_user.png" alt="Default Photo">
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($patient['full_name'] ?? '') ?></td>
                    <td><?= htmlspecialchars($patient['age'] ?? '') ?></td>
                    <td><?= htmlspecialchars($patient['gender'] ?? '') ?></td>
                    <td><?= htmlspecialchars($patient['ward'] ?? '') ?></td>
                    <td><?= htmlspecialchars($patient['status'] ?? '') ?></td>
                    <td><?= htmlspecialchars($patient['diagnosis'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($patient['treatment_plan'] ?? 'N/A') ?></td>
                    <td>
                        <a class="button" href="assign_treatment.php?id=<?= $patient['id'] ?>">Assign / Edit</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="empty">No patient diagnosis records found.</div>
<?php endif; ?>

</body>
</html>
