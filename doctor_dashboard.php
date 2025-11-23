<?php
session_start();
include('../backend/db.php');

// ✅ Ensure only doctors access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$doctor = $result->fetch_assoc();
$fullname = htmlspecialchars($doctor['fullname'] ?? 'Doctor');
$department = $doctor['department'] ?? 'General';
$today = date('Y-m-d');

// --- Fetch Stats ---
$totalPatients = $conn->query("SELECT COUNT(*) AS c FROM patients")->fetch_assoc()['c'] ?? 0;
$newPatients = $conn->query("SELECT COUNT(*) AS c FROM patients WHERE DATE(admission_date)='$today'")->fetch_assoc()['c'] ?? 0;
$treatedToday = $conn->query("SELECT COUNT(*) AS c FROM treatments WHERE DATE(date_assigned)='$today'")->fetch_assoc()['c'] ?? 0;
$discharged = $conn->query("SELECT COUNT(*) AS c FROM patients WHERE DATE(discharge_date)='$today'")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard - Toto Ward</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
  color: #333;
  animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(15px);}
  to {opacity: 1; transform: translateY(0);}
}

header {
  background: linear-gradient(90deg, #0d47a1, #42a5f5);
  color: white;
  text-align: center;
  padding: 25px 20px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  position: relative;
}

header h1 { margin: 0; font-size: 26px; }
header p { font-size: 15px; }

header form {
  position: absolute;
  right: 20px;
  top: 20px;
}

.logout {
  background: #e53935;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}
.logout:hover { background: #b71c1c; }

main { padding: 30px; text-align: center; }

.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
  gap: 25px;
  margin-bottom: 40px;
}

.stat-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  padding: 25px;
  transition: all 0.4s ease;
  cursor: pointer;
}
.stat-card:hover {
  transform: translateY(-10px) scale(1.03);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.stat-card h3 {
  color: #1976d2;
  font-size: 18px;
}
.stat-number {
  font-size: 34px;
  color: #0d47a1;
  font-weight: bold;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 25px;
}

.card {
  background: white;
  border-radius: 14px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  padding: 30px 20px;
  transition: all 0.4s ease;
  cursor: pointer;
  position: relative;
}
.card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  background: #f3f8fe;
}
.card h3 {
  color: #1565c0;
  margin-bottom: 10px;
}
.card p {
  color: #555;
  font-size: 0.95rem;
  margin-bottom: 15px;
}

footer {
  text-align: center;
  background: #f5f5f5;
  color: #555;
  padding: 15px;
  margin-top: 40px;
  font-size: 14px;
}
</style>
</head>
<body>

<header>
  <h1>👨‍⚕️ Doctor Dashboard - Welcome, <?php echo $fullname; ?></h1>
  <p>Department: <?php echo htmlspecialchars($department); ?></p>
  <form action="../backend/logout.php" method="POST">
    <button class="logout" name="logout">Logout</button>
  </form>
</header>

<main>
  <h2>📈 Today's Overview</h2>
  <div class="stats">
    <div class="stat-card" onclick="location.href='../backend/all_patients.php'">
      <h3>Total Patients</h3>
      <div class="stat-number" id="totalPatients"><?php echo $totalPatients; ?></div>
    </div>
    <div class="stat-card" onclick="location.href='../backend/new_patients.php'">
      <h3>New Patients Today</h3>
      <div class="stat-number" id="newPatients"><?php echo $newPatients; ?></div>
    </div>
    <div class="stat-card" onclick="location.href='../backend/treatments_today.php'">
      <h3>Treatments Assigned</h3>
      <div class="stat-number" id="treatedToday"><?php echo $treatedToday; ?></div>
    </div>
    <div class="stat-card" onclick="location.href='../backend/discharged_today.php'">
      <h3>Discharged</h3>
      <div class="stat-number" id="discharged"><?php echo $discharged; ?></div>
    </div>
  </div>

  <h2>🩺 Doctor Tools</h2>
  <div class="grid">
    <div class="card" onclick="location.href='../backend/manage_treatments.php'">
      <h3>Manage Treatments</h3>
      <p>View and manage treatment plans for patients.</p>
    </div>
    <div class="card" onclick="location.href='../backend/patient_files.php'">
      <h3>Patient Files</h3>
      <p>Access and review full patient medical records.</p>
    </div>
    <div class="card" onclick="location.href='../backend/patient_diagnosis.php'">
      <h3>Diagnosis Reports</h3>
      <p>Enter or review diagnoses and doctor’s notes.</p>
    </div>
    <div class="card" onclick="location.href='../backend/ward_reports.php'">
      <h3>Ward Reports</h3>
      <p>Generate and analyze ward performance summaries.</p>
    </div>
  </div>
</main>

<footer>
  © <?php echo date('Y'); ?> Toto Ward | Doctor Portal
</footer>

<script>
// Animate counter numbers
function animateValue(id, start, end, duration) {
  if (start === end) return;
  let range = end - start;
  let current = start;
  let increment = end > start ? 1 : -1;
  let stepTime = Math.abs(Math.floor(duration / range));
  let obj = document.getElementById(id);
  let timer = setInterval(() => {
    current += increment;
    obj.textContent = current;
    if (current == end) clearInterval(timer);
  }, stepTime);
}

window.onload = () => {
  document.querySelectorAll('.stat-number').forEach(num => {
    const val = parseInt(num.textContent);
    animateValue(num.id, 0, val, 1000);
  });
};
</script>

</body>
</html>
