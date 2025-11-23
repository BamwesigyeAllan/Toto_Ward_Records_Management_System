<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../index.php");
    exit();
}

include("../backend/db.php");

// Fetch patient details from DB
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$patient = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Dashboard - Toto Ward</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
  <h1>Welcome, <?php echo $patient['fullname']; ?> 👋</h1>
  <p>Ward: <strong><?php echo $patient['ward']; ?></strong></p>
  <a href="../backend/logout.php">Logout</a>
</header>

<main>
  <h2>Your Health Summary</h2>
  <ul>
    <li><strong>Email:</strong> <?php echo $patient['email']; ?></li>
    <li><strong>Role:</strong> <?php echo ucfirst($patient['role']); ?></li>
    <li><strong>Ward:</strong> <?php echo $patient['ward']; ?></li>
  </ul>

  <h3>Your Ward Section</h3>
  <?php
    switch(strtolower($patient['ward'])) {
        case 'high dependence':
            echo "<a href='../wards/high_dependence.php'>Enter High Dependence Unit</a>";
            break;
        case 'critical':
            echo "<a href='../wards/critical.php'>Enter Critical Care</a>";
            break;
        case 'acute':
            echo "<a href='../wards/acute.php'>Enter Acute Ward</a>";
            break;
        case 'nicu':
            echo "<a href='../wards/nicu.php'>Enter Neonatal Intensive Care Unit</a>";
            break;
        case 'malnutrition':
            echo "<a href='../wards/malnutrition.php'>Enter Malnutrition Ward (Natasha)</a>";
            break;
        default:
            echo "<p>No ward assigned yet. Please contact administration.</p>";
    }
  ?>
</main>
</body>
</html>
