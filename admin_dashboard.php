<?php
session_start();
include("../backend/db.php");

// ✅ Restrict to Admins Only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../index.php?error=Access Denied");
  exit();
}

// ✅ Fetch totals safely
$totalPatients = $conn->query("SELECT COUNT(*) AS count FROM patients")->fetch_assoc()['count'] ?? 0;
$totalDoctors  = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role='doctor'")->fetch_assoc()['count'] ?? 0;
$totalNurses   = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role='nurse'")->fetch_assoc()['count'] ?? 0;
$totalAdmins   = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role='admin'")->fetch_assoc()['count'] ?? 0;

// ✅ Optional ticker (latest activities or notifications)
$latestPatients = $conn->query("SELECT full_name, admission_date FROM patients ORDER BY admission_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Toto Ward</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
/* ==== GENERAL PAGE STYLING ==== */
body {
  font-family: "Poppins", sans-serif;
  margin: 0; background: #eef2f7; color: #333;
  overflow-x: hidden;
}

header {
  background: linear-gradient(90deg, #1a73e8, #155ab6);
  color: white;
  padding: 20px;
  text-align: center;
  box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

header h1 { margin: 0; font-size: 26px; }
header p { margin: 5px 0; font-size: 15px; }

.logout {
  position: absolute; top: 20px; right: 30px;
  color: white; text-decoration: none; font-weight: 500;
  transition: 0.3s;
}
.logout:hover { color: #ffd700; }

/* ==== DASHBOARD CARDS ==== */
.container {
  padding: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 25px;
  width: 80%;
  margin-bottom: 40px;
}

.card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  cursor: pointer;
  position: relative;
}
.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.card h3 { color: #1a73e8; margin-bottom: 10px; }
.card p {
  font-size: 28px;
  font-weight: 600;
  color: #333;
  animation: fadeIn 1.2s ease-in;
}

/* Icons overlay */
.card::before {
  content: "";
  position: absolute;
  top: -20px; right: -20px;
  width: 70px; height: 70px;
  background: #1a73e820;
  border-radius: 50%;
  z-index: 0;
}

/* ==== WARD LINKS ==== */
.wards {
  text-align: center;
  margin-top: 30px;
}
.wards h2 { color: #1a73e8; margin-bottom: 15px; }
.wards a {
  display: inline-block;
  margin: 10px;
  padding: 15px 25px;
  background: #1a73e8;
  color: white;
  border-radius: 10px;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
}
.wards a:hover {
  background: #155ab6;
  transform: scale(1.05);
}

/* ==== ADMIN ACTION LINKS ==== */
.admin-links {
  margin-top: 50px;
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 80%;
  text-align: center;
}
.admin-links h3 { color: #1a73e8; margin-bottom: 20px; }
.admin-links ul {
  list-style: none; padding: 0; margin: 0;
  display: flex; flex-wrap: wrap; justify-content: center;
}
.admin-links li { margin: 10px; }
.admin-links a {
  text-decoration: none;
  background: #f1f5ff;
  color: #1a73e8;
  padding: 10px 20px;
  border-radius: 8px;
  transition: 0.3s;
  font-weight: 500;
}
.admin-links a:hover {
  background: #1a73e8;
  color: white;
}

/* ==== LIVE TICKER ==== */
.ticker {
  width: 100%;
  background: #fdf6e3;
  padding: 10px;
  overflow: hidden;
  border-top: 2px solid #ffe082;
  font-size: 14px;
}
.ticker span {
  display: inline-block;
  padding-right: 40px;
  animation: ticker 20s linear infinite;
  color: #444;
}
@keyframes ticker {
  from { transform: translateX(100%); }
  to { transform: translateX(-100%); }
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<header>
  <h1>👩‍⚕️ Admin Dashboard - Toto Ward</h1>
  <p>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>!</p>
  <a href="../backend/logout.php" class="logout">Logout</a>
</header>

<!-- 🔄 LIVE TICKER OF LATEST PATIENTS -->
<div class="ticker">
  <?php if ($latestPatients && $latestPatients->num_rows > 0): ?>
    <?php while ($p = $latestPatients->fetch_assoc()): ?>
      <span>🆕 <?= htmlspecialchars($p['full_name']) ?> admitted on <?= htmlspecialchars($p['admission_date']) ?></span>
    <?php endwhile; ?>
  <?php else: ?>
      <span>No recent admissions.</span>
  <?php endif; ?>
</div>

<div class="container">
  <!-- 📊 Summary Cards -->
  <div class="cards">
    <div class="card" onclick="window.location.href='../dashboards/admin_manage_users.php'">
      <h3>👨‍⚕️ Doctors</h3>
      <p><?= $totalDoctors ?></p>
    </div>
    <div class="card" onclick="window.location.href='../dashboards/admin_manage_users.php'">
      <h3>👩‍⚕️ Nurses</h3>
      <p><?= $totalNurses ?></p>
    </div>
    <div class="card" onclick="window.location.href='../dashboards/admin_manage_users.php'">
      <h3>🧑‍💼 Admins</h3>
      <p><?= $totalAdmins ?></p>
    </div>
    <div class="card" onclick="window.location.href='../dashboards/admin_all_patients.php'">
      <h3>🏥 Patients</h3>
      <p><?= $totalPatients ?></p>
    </div>
  </div>

  <!-- 🏥 Wards Overview -->
  <div class="wards">
    <h2>🏥 Wards Overview</h2>
    <a href="../wards/critical.php">Critical Ward</a>
    <a href="../wards/acute.php">Acute Ward</a>
    <a href="../wards/nicu.php">NICU</a>
    <a href="../wards/malnutrition.php">Malnutrition</a>
  </div>

  <!-- ⚙️ Admin Management Links -->
  <div class="admin-links">
    <h3>⚙️ Administrative Actions</h3>
    <ul>
      <li><a href="../dashboards/admin_manage_users.php">Manage Users (Doctors, Nurses, Patients)</a></li>
      <li><a href="../dashboards/admin_manage_wards.php">Manage Wards</a></li>
      <li><a href="../dashboards/admin_reports.php">Generate Reports</a></li>
    </ul>
  </div>
</div>

</body>
</html>
