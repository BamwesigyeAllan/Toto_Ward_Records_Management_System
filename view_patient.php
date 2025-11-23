<?php
session_start();
include("db.php");

// ✅ Access Control
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ Get patient ID safely
$patient_id = $_GET['id'] ?? null;
if (!$patient_id || !is_numeric($patient_id)) {
    die("<h2 style='text-align:center;color:red;'>Invalid or missing patient ID.</h2>");
}

// ✅ Fetch patient details
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("<h2 style='text-align:center;color:red;'>Patient not found.</h2>");
}

$patient = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Patient - <?= htmlspecialchars($patient['full_name']) ?> | Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
  font-family: "Poppins", sans-serif;
  background: linear-gradient(135deg, #bbdefb, #e3f2fd);
  margin: 0;
  padding: 0;
}
header {
  background: linear-gradient(90deg, #3d88d2ff, #42a5f5);
  color: white;
  text-align: center;
  padding: 25px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.2);
  animation: fadeDown 0.8s ease-in-out;
}
@keyframes fadeDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
.container {
  width: 90%;
  max-width: 900px;
  margin: 40px auto;
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.1);
  animation: fadeIn 0.7s ease-in-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
h1 {
  text-align: center;
  color: #1976d2;
}
.patient-info {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
  margin-top: 20px;
}
.info-card {
  background: #f5faff;
  padding: 15px;
  border-radius: 10px;
  border-left: 5px solid #1976d2;
  transition: 0.3s;
}
.info-card:hover {
  background: #e3f2fd;
  transform: translateY(-4px);
}
.info-card h3 {
  margin: 0;
  color: #0d47a1;
  font-size: 16px;
}
.info-card p {
  margin: 5px 0 0;
  color: #333;
}
.actions {
  text-align: center;
  margin-top: 30px;
}
.actions a {
  display: inline-block;
  text-decoration: none;
  color: white;
  padding: 10px 18px;
  margin: 5px;
  border-radius: 8px;
  transition: 0.3s;
}
.back-btn { background: #546e7a; }
.edit-btn { background: #1976d2; }
.download-btn { background: #43a047; }
.back-btn:hover { background: #37474f; transform: scale(1.05); }
.edit-btn:hover { background: #0d47a1; transform: scale(1.05); }
.download-btn:hover { background: #2e7d32; transform: scale(1.05); }

footer {
  text-align: center;
  padding: 15px;
  color: #555;
  background: #f5f5f5;
  margin-top: 40px;
  border-top: 1px solid #ddd;
}
</style>
</head>
<body>

<header>
  <h1>👩‍⚕️ Patient Details</h1>
  <p>Viewing record of <?= htmlspecialchars($patient['full_name']) ?></p>
</header>

<div class="container">
  <div class="patient-info">
    <div class="info-card">
      <h3>Full Name</h3>
      <p><?= htmlspecialchars($patient['full_name']) ?></p>
    </div>

    <div class="info-card">
      <h3>Gender</h3>
      <p><?= htmlspecialchars($patient['gender']) ?></p>
    </div>

    <div class="info-card">
      <h3>Ward</h3>
      <p><?= htmlspecialchars($patient['ward']) ?></p>
    </div>

    <div class="info-card">
      <h3>Date of Birth</h3>
      <p><?= htmlspecialchars($patient['dob'] ?? '-') ?></p>
    </div>

    <div class="info-card">
      <h3>Admission Date</h3>
      <p><?= htmlspecialchars($patient['admission_date'] ?? '-') ?></p>
    </div>

    <div class="info-card">
      <h3>Discharge Date</h3>
      <p><?= htmlspecialchars($patient['discharge_date'] ?? '-') ?></p>
    </div>

    <div class="info-card">
      <h3>Guardian Name</h3>
      <p><?= htmlspecialchars($patient['guardian_name'] ?? '-') ?></p>
    </div>

    <div class="info-card">
      <h3>Contact</h3>
      <p><?= htmlspecialchars($patient['guardian_contact'] ?? '-') ?></p>
    </div>

    <div class="info-card" style="grid-column: 1 / -1;">
      <h3>Medical Notes</h3>
      <p><?= nl2br(htmlspecialchars($patient['medical_notes'] ?? 'No notes available.')) ?></p>
    </div>
  </div>

  <div class="actions">
    <a href="patient_files.php" class="back-btn">⬅ Back</a>
    <a href="edit_patient.php?id=<?= $patient['id'] ?>" class="edit-btn">✏ Edit</a>
    <a href="download_file.php?id=<?= $patient['id'] ?>" class="download-btn">⬇ Download</a>
  </div>
</div>

<footer>
  &copy; <?= date('Y'); ?> Toto Ward | Patient Management System
</footer>

</body>
</html>
