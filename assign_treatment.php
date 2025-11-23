<?php
include("db.php");

$patient = null;
$error = "";

// ✅ Validate and fetch patient ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM patients WHERE id = $id LIMIT 1";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    } else {
        $error = "❌ Patient not found.";
    }
} else {
    $error = "❌ Invalid or missing patient ID.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assign Treatment - Toto Ward</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
      body {
          font-family: 'Poppins', sans-serif;
          background: linear-gradient(135deg, #e8f0ff, #f9f9ff);
          margin: 0;
          padding: 0;
          display: flex;
          flex-direction: column;
          align-items: center;
          min-height: 100vh;
      }

      .container {
          background: #fff;
          width: 90%;
          max-width: 700px;
          margin-top: 40px;
          border-radius: 20px;
          box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
          padding: 30px;
          text-align: center;
          transition: transform 0.3s ease;
      }

      .container:hover {
          transform: translateY(-5px);
      }

      h2 {
          color: #2b67f6;
          margin-bottom: 20px;
      }

      .patient-photo {
          width: 120px;
          height: 120px;
          border-radius: 50%;
          object-fit: cover;
          border: 3px solid #2b67f6;
          margin-bottom: 10px;
      }

      .patient-info {
          background: #f1f5ff;
          border-radius: 10px;
          padding: 15px;
          text-align: left;
          font-size: 16px;
          margin-bottom: 20px;
      }

      form {
          display: flex;
          flex-direction: column;
          gap: 15px;
      }

      textarea, input, select {
          width: 100%;
          padding: 10px;
          border-radius: 8px;
          border: 1px solid #ccc;
          font-size: 15px;
      }

      textarea:focus, input:focus, select:focus {
          border-color: #2b67f6;
          outline: none;
          box-shadow: 0 0 5px rgba(43,103,246,0.3);
      }

      button {
          background: #2b67f6;
          color: white;
          border: none;
          padding: 12px;
          border-radius: 10px;
          font-size: 16px;
          cursor: pointer;
          transition: 0.3s;
      }

      button:hover {
          background: #184bcc;
      }

      .error {
          background: #ffe5e5;
          color: #c00;
          padding: 10px;
          border-radius: 8px;
          margin-bottom: 20px;
          width: 90%;
          text-align: center;
      }

      .back-btn {
          display: inline-block;
          margin-top: 10px;
          color: #2b67f6;
          text-decoration: none;
          font-weight: 500;
      }

      .back-btn:hover {
          text-decoration: underline;
      }
  </style>
</head>
<body>

<?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error ?? '') ?></div>
<?php else: ?>
    <div class="container">
        <h2>🩺 Assign Treatment</h2>

        <?php if (!empty($patient['photo'])): ?>
            <img src="../uploads/<?= htmlspecialchars($patient['photo'] ?? '') ?>" alt="Patient Photo" class="patient-photo">
        <?php else: ?>
            <img src="../assets/default_user.png" alt="No Photo" class="patient-photo">
        <?php endif; ?>

        <div class="patient-info">
            <strong>Name:</strong> <?= htmlspecialchars($patient['full_name'] ?? '') ?><br>
            <strong>Age:</strong> <?= htmlspecialchars($patient['age'] ?? '') ?><br>
            <strong>Ward:</strong> <?= htmlspecialchars($patient['ward'] ?? '') ?><br>
            <strong>Status:</strong> <?= htmlspecialchars($patient['status'] ?? '') ?><br>
            <strong>Condition:</strong> <?= htmlspecialchars($patient['condition'] ?? '') ?><br>
        </div>

        <form method="POST" action="save_treatment.php">
            <input type="hidden" name="patient_id" value="<?= htmlspecialchars($patient['id'] ?? '') ?>">

            <label><strong>Diagnosis</strong></label>
            <textarea name="diagnosis" placeholder="Enter diagnosis..." required></textarea>

            <label><strong>Treatment Plan</strong></label>
            <textarea name="treatment" placeholder="Enter treatment plan..." required></textarea>

            <label><strong>Ward/Unit</strong></label>
            <input type="text" name="unit" placeholder="Enter assigned unit or ward" value="<?= htmlspecialchars($patient['ward'] ?? '') ?>">

            <label><strong>Doctor Assigned</strong></label>
            <input type="text" name="doctor" placeholder="Enter doctor's name" required>

            <button type="submit">✅ Save Treatment</button>
        </form>

        <a href="queue.php" class="back-btn">← Back to Queue</a>
    </div>
<?php endif; ?>

</body>
</html>
