<?php
session_start();
include('db.php');

// Allow only logged-in users
if (!isset($_SESSION['role'])) {
    header('Location: ../index.php?error=' . urlencode('Access denied'));
    exit;
}

// Fetch patients treated/admitted/discharged today
$query = "
    SELECT 
        id,
        patient_no,
        full_name,
        age,
        gender,
        ward,
        treatment,
        treatment_plan,
        doctor_name,
        nurse_name,
        admission_date,
        discharge_date,
        status
    FROM patients
    WHERE DATE(admission_date) = CURDATE()
       OR DATE(discharge_date) = CURDATE()
       OR (DATE(NOW()) BETWEEN admission_date AND IFNULL(discharge_date, NOW()))
    ORDER BY admission_date DESC
";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Treatments Today - Toto Ward</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h1 {
            background: #1a73e8;
            color: #fff;
            padding: 14px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .back {
            display: inline-block;
            background: #1a73e8;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .back:hover {
            background: #155bb5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 10px;
            text-align: left;
        }
        th {
            background: #e9f1fe;
            color: #333;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f8fbff;
        }
        tr:hover {
            background: #f1f6ff;
        }
        .no-data {
            text-align: center;
            color: #666;
            font-size: 1.1em;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <a href="../dashboards/nurse_dashboard.php" class="back">← Back to Dashboard</a>
    <h1>Treatments Administered Today</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>#</th>
                <th>Patient No</th>
                <th>Full Name</th>
                <th>Ward</th>
                <th>Doctor</th>
                <th>Nurse</th>
                <th>Treatment</th>
                <th>Treatment Plan</th>
                <th>Status</th>
                <th>Admission Date</th>
                <th>Discharge Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['patient_no'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['ward'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['doctor_name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['nurse_name'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['treatment'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['treatment_plan'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['status'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['admission_date'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['discharge_date'] ?? ''); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-data">No treatments have been recorded today.</p>
    <?php endif; ?>
</body>
</html>
