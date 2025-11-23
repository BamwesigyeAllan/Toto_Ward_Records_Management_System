<?php
session_start();
include("db.php");

// ✅ Access control
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    header("Location: ../index.php?error=unauthorized");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// ✅ Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $description = $_POST['treatment_description'] ?? '';
    $status = $_POST['status'] ?? 'ongoing';
    $date_assigned = $_POST['date_assigned'] ?? date('Y-m-d');

    if ($patient_id && $description) {
        $stmt = $conn->prepare("INSERT INTO treatments (patient_id, doctor_id, treatment_description, date_assigned, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $patient_id, $user_id, $description, $date_assigned, $status);
        if ($stmt->execute()) {
            $message = "✅ Treatment added successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "⚠️ Please select a patient and enter a treatment description.";
    }
}

// ✅ Fetch all patients for dropdown
$patients = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Treatment - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    margin:0; font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#e3f2fd,#bbdefb);
    color:#333;
}
header {
    background: linear-gradient(90deg,#1976d2,#42a5f5);
    color:white; text-align:center; padding:20px;
    box-shadow:0 3px 8px rgba(0,0,0,0.2);
}
header h1 { margin:0; font-size:28px; }
.container {
    width:90%; max-width:700px;
    margin:40px auto; background:white;
    border-radius:12px; box-shadow:0 6px 14px rgba(0,0,0,0.1);
    padding:30px; animation:fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
    from {opacity:0; transform:translateY(20px);}
    to {opacity:1; transform:translateY(0);}
}
form { display:flex; flex-direction:column; gap:15px; }
input, select, textarea, button {
    padding:10px; border-radius:8px; border:1px solid #ccc; font-size:1em;
}
textarea { resize:vertical; min-height:100px; }
button {
    background:#1976d2; color:white; border:none; cursor:pointer; transition:0.3s;
}
button:hover { background:#0d47a1; }
.message { padding:10px; border-radius:6px; margin-bottom:15px; }
.success { background:#d4edda; color:#155724; }
.error { background:#f8d7da; color:#721c24; }
footer { text-align:center; padding:15px; color:#555; background:#f5f5f5; margin-top:40px; }
</style>
</head>
<body>

<header>
    <h1>➕ Add Treatment</h1>
</header>

<div class="container">
    <?php if($message): ?>
        <div class="message <?= strpos($message,'✅')===0 ? 'success':'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Patient:</label>
        <select name="patient_id" required>
            <option value="">-- Select Patient --</option>
            <?php while($p = $patients->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['full_name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Treatment Description:</label>
        <textarea name="treatment_description" placeholder="Describe the treatment..." required></textarea>

        <label>Status:</label>
        <select name="status" required>
            <option value="ongoing" selected>Ongoing</option>
            <option value="completed">Completed</option>
            <option value="pending">Pending</option>
        </select>

        <label>Date Assigned:</label>
        <input type="date" name="date_assigned" value="<?= date('Y-m-d') ?>" required>

        <button type="submit">Add Treatment</button>
    </form>
</div>

<footer>
    &copy; <?= date('Y'); ?> Toto Ward | Treatment Management
</footer>

</body>
</html>
