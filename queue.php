<?php
session_start();
include("db.php");

// ✅ Access control
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ Fetch patients
$query = "SELECT id, full_name, ward, unit, status, photo FROM patients ORDER BY ward ASC, id ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Queue - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
  body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    margin: 0;
    padding: 0;
  }
  header {
    background: linear-gradient(90deg, #1565c0, #42a5f5);
    color: white;
    text-align: center;
    padding: 20px 0;
    font-size: 24px;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
  }
  .container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    background: white;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
  }
  h2 {
    color: #1565c0;
    text-align: center;
    margin-bottom: 20px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    padding: 12px;
    text-align: center;
  }
  th {
    background-color: #1976d2;
    color: white;
  }
  tr:nth-child(even) {
    background-color: #f4f8fb;
  }
  tr:hover {
    background-color: #e1f5fe;
    transition: 0.3s;
  }
  img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #bbdefb;
  }
  .btn {
    background: #1976d2;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
  }
  .btn:hover {
    background: #0d47a1;
  }
  .status {
    font-weight: bold;
    color: #388e3c;
  }
</style>
</head>
<body>

<header>🏥 Toto Ward - Patient Queue</header>

<div class="container">
  <h2>Patients Currently Admitted</h2>

  <table border="0">
    <tr>
      <th>Photo</th>
      <th>Full Name</th>
      <th>Ward</th>
      <th>Unit</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
      <?php while ($patient = $result->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if (!empty($patient['photo'])): ?>
              <img src="../uploads/<?= htmlspecialchars($patient['photo'] ?? ''); ?>" alt="Patient Photo">
            <?php else: ?>
              <img src="../assets/default_user.png" alt="Default Photo">
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($patient['full_name'] ?? 'Unknown'); ?></td>
          <td><?= htmlspecialchars($patient['ward'] ?? ''); ?></td>
          <td><?= htmlspecialchars($patient['unit'] ?? ''); ?></td>
          <td class="status"><?= htmlspecialchars($patient['status'] ?? ''); ?></td>
          <td>
            <a href="assign_treatment.php?id=<?= $patient['id']; ?>" class="btn">💊 Assign Treatment</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No patients found.</td></tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>
