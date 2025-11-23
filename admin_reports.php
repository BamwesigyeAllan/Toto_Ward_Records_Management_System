<?php
session_start();
include("../backend/db.php");

// ✅ Restrict to admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?error=Unauthorized access");
    exit();
}

// Initialize filters and variables
$filter = $_POST['filter'] ?? 'all';
$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';
$report_data = [];
$query = "";

// ✅ Process report generation
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    switch ($filter) {
        case 'patients':
            $query = "SELECT id, fullname, gender, ward, admission_date FROM patients";
            if (!empty($start_date) && !empty($end_date)) {
                $query .= " WHERE DATE(admission_date) BETWEEN '$start_date' AND '$end_date'";
            }
            break;

        case 'doctors':
            // removed specialization since that column may not exist
            $query = "SELECT id, fullname, email, role FROM users WHERE role='doctor'";
            break;

        case 'nurses':
            $query = "SELECT id, fullname, email, role FROM users WHERE role='nurse'";
            break;

        case 'wards':
            $query = "SELECT id, ward_name, capacity FROM wards";
            break;

        default:
            $query = "SELECT * FROM patients";
            break;
    }

    // ✅ Execute query
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $report_data[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📊 Admin Reports - Toto Ward</title>
<style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
  animation: fadeIn 0.8s ease-in-out;
}
header {
  background: #1565c0;
  color: white;
  text-align: center;
  padding: 20px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.container {
  width: 90%;
  max-width: 1100px;
  margin: 30px auto;
  background: white;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  animation: slideUp 0.6s ease-in-out;
}
h2 { 
  text-align: center; 
  color: #333; 
  font-weight: 600;
}

form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: center;
  margin-bottom: 25px;
}

select, input[type="date"], button {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 1em;
  transition: all 0.3s;
}

button {
  background: #1565c0;
  color: white;
  border: none;
  cursor: pointer;
}
button:hover {
  background: #0d47a1;
  transform: scale(1.05);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  animation: fadeInTable 0.5s ease-in;
}
th, td {
  border-bottom: 1px solid #ddd;
  text-align: left;
  padding: 10px;
}
th {
  background: #f1f1f1;
  color: #333;
}
tr:hover {
  background-color: #f9f9f9;
  transition: 0.3s;
}

.actions {
  text-align: right;
  margin-top: 15px;
}

.export-btn {
  background: green;
  color: white;
  padding: 8px 15px;
  border-radius: 8px;
  text-decoration: none;
  margin-right: 10px;
  transition: all 0.3s;
}
.export-btn:hover { background: darkgreen; transform: scale(1.05); }

footer {
  background: #0d47a1;
  color: white;
  text-align: center;
  padding: 10px 0;
  margin-top: 40px;
}

/* ✅ Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
@keyframes slideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInTable {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<header>
  <h1>📊 Admin Reports - Toto Ward</h1>
  <p>Generate and export system data reports</p>
</header>

<div class="container">
  <h2>🧾 Generate Reports</h2>
  
  <form method="POST">
    <select name="filter" required>
      <option value="all" <?= ($filter=='all')?'selected':'' ?>>All Patients</option>
      <option value="patients" <?= ($filter=='patients')?'selected':'' ?>>Patients</option>
      <option value="doctors" <?= ($filter=='doctors')?'selected':'' ?>>Doctors</option>
      <option value="nurses" <?= ($filter=='nurses')?'selected':'' ?>>Nurses</option>
      <option value="wards" <?= ($filter=='wards')?'selected':'' ?>>Wards</option>
    </select>

    <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
    <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
    
    <button type="submit">🔍 Generate</button>
  </form>

  <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
    <div class="actions">
      <a href="../backend/export_report.php?type=pdf&filter=<?= urlencode($filter) ?>" class="export-btn">📄 Export PDF</a>
      <a href="../backend/export_report.php?type=csv&filter=<?= urlencode($filter) ?>" class="export-btn" style="background:#f39c12;">📁 Export CSV</a>
    </div>

    <table>
      <tr>
        <?php if (!empty($report_data)): ?>
          <?php foreach (array_keys($report_data[0]) as $col): ?>
            <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $col))) ?></th>
          <?php endforeach; ?>
        <?php else: ?>
          <th>No data found</th>
        <?php endif; ?>
      </tr>

      <?php foreach ($report_data as $row): ?>
        <tr>
          <?php foreach ($row as $cell): ?>
            <td><?= htmlspecialchars((string)($cell ?? '')) ?></td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; <?= date("Y") ?> Toto Ward | All Rights Reserved</p>
</footer>

</body>
</html>
