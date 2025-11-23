<?php
session_start();
include('../backend/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'nurse') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$nurse = $result->fetch_assoc();
$fullname = htmlspecialchars($nurse['fullname'] ?? 'Nurse');
$ward = $nurse['ward'] ?? 'Unassigned';
$today = date('Y-m-d');

// --- Fetch stats safely ---
$totalPatients = 0;
$wardPatients = 0;
$newAdmissions = 0;
$dischargedToday = 0;

$res = $conn->query("SHOW COLUMNS FROM patients");
$columns = [];
while ($c = $res->fetch_assoc()) $columns[] = $c['Field'];

$colWard = in_array('ward', $columns) ? 'ward' : (in_array('wards', $columns) ? 'wards' : null);
$colAdmission = in_array('admission_date', $columns) ? 'admission_date' : null;
$colDischarge = in_array('discharge_date', $columns) ? 'discharge_date' : null;

$totalPatients = $conn->query("SELECT COUNT(*) AS c FROM patients")->fetch_assoc()['c'] ?? 0;

if ($colWard) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE LOWER($colWard)=LOWER(?)");
    $stmt->bind_param('s', $ward);
    $stmt->execute();
    $wardPatients = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
    $stmt->close();
}

if ($colAdmission) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE DATE($colAdmission)=?");
    $stmt->bind_param('s', $today);
    $stmt->execute();
    $newAdmissions = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
    $stmt->close();
}

if ($colDischarge) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE DATE($colDischarge)=?");
    $stmt->bind_param('s', $today);
    $stmt->execute();
    $dischargedToday = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Nurse Dashboard - Toto Ward</title>
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #e3f2fd, #bbdefb);
  color: #333;
}
header {
  background: linear-gradient(90deg, #1976d2, #42a5f5);
  color: white;
  padding: 20px;
  text-align: center;
  position: relative;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
header h1 { margin: 0; font-size: 28px; }
header p { font-size: 16px; }
header form { position: absolute; right: 25px; top: 20px; }
.logout {
  background: #ef5350; color: white; border: none;
  padding: 8px 15px; border-radius: 6px; cursor: pointer;
  transition: background 0.3s;
}
.logout:hover { background: #c62828; }
main { padding: 30px; text-align: center; }
h2 { color: #0d47a1; margin-bottom: 25px; }

.stats {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 25px; margin-bottom: 40px;
}
.stat-card {
  background: white; border-radius: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  padding: 20px; transition: transform 0.3s ease;
}
.stat-card:hover { transform: translateY(-8px); }
.stat-card h3 { font-size: 18px; color: #1976d2; }
.stat-number { font-size: 36px; font-weight: bold; color: #0d47a1; }

.grid {
  display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}
.card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  padding: 25px;
  transition: 0.3s ease;
}
.card:hover { transform: translateY(-5px); box-shadow: 0 6px 18px rgba(0,0,0,0.15); }
.card h3 { color: #1976d2; }
.card p { color: #555; font-size: 0.95rem; }
.card a {
  display: inline-block; text-decoration: none;
  background: #1976d2; color: white;
  padding: 10px 18px; border-radius: 6px; margin-top: 10px;
}
.card a:hover { background: #0d47a1; }

footer {
  text-align: center; padding: 15px;
  background: #f1f1f1; color: #555; margin-top: 40px;
  font-size: 14px;
}
</style>
</head>
<body>

<header>
  <h1>👩‍⚕️ Nurse Dashboard - Welcome, <?php echo $fullname; ?></h1>
  <p>Ward Assigned: <?php echo htmlspecialchars($ward); ?></p>
  <form action="../backend/logout.php" method="POST">
    <button class="logout" name="logout">Logout</button>
  </form>
</header>

<main>
  <h2>📊 Live Patient Statistics</h2>
  <div class="stats">
    <div class="stat-card">
      <h3>Total Patients</h3>
      <div class="stat-number" id="totalPatients"><?php echo $totalPatients; ?></div>
    </div>
    <div class="stat-card">
      <h3>Patients in <?php echo htmlspecialchars($ward); ?></h3>
      <div class="stat-number" id="wardPatients"><?php echo $wardPatients; ?></div>
    </div>
    <div class="stat-card">
      <h3>New Admissions Today</h3>
      <div class="stat-number" id="newAdmissions"><?php echo $newAdmissions; ?></div>
    </div>
    <div class="stat-card">
      <h3>Discharged Today</h3>
      <div class="stat-number" id="dischargedToday"><?php echo $dischargedToday; ?></div>
    </div>
  </div>

  <h2>🩺 Ward Tools & Management</h2>
  <div class="grid">
    <div class="card">
      <h3>Manage Patients</h3>
      <p>Add a new patient to your ward.</p>
      <a href="../backend/manage_patients.php">Open</a>
    </div>

    <div class="card">
      <h3>Patient Queue</h3>
      <p>View patients waiting for admission.</p>
      <a href="../backend/queue.php">Open</a>
    </div>

    <div class="card">
      <h3>Register Patient</h3>
      <p>Update or assign treatment plans.</p>
      <a href="../backend/register_patient.php">Open</a>
    </div>

    <div class="card">
      <h3>Ward Clearance</h3>
      <p>Clear completed patient records.</p>
      <a href="../backend/clearance.php">Open</a>
    </div>

    <div class="card">
      <h3>Discharge Patient</h3>
      <p>Process patient discharges efficiently.</p>
      <a href="../backend/discharge.php">Open</a>
    </div>

    <div class="card">
      <h3>Ward Reports</h3>
      <p>Analyze ward performance & outcomes.</p>
      <a href="../backend/ward_reports.php">Open</a>
    </div>
  </div>
</main>

<footer>
  © <?php echo date('Y'); ?> Toto Ward | Nurse Portal
</footer>

<script>
function animateValue(id, start, end, duration) {
  if (start === end) return;
  let range = end - start, current = start, increment = end > start ? 1 : -1;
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
