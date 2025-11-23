<?php
session_start();
include('../backend/db.php');

// Only doctor/nurse can register patients
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    header('Location: ../index.php');
    exit;
}

// Initialize message
$msg = '';

// Auto-generate patient number
function generatePatientNo($conn) {
    $result = $conn->query("SELECT MAX(id) as max_id FROM patients");
    $row = $result->fetch_assoc();
    $next_id = $row['max_id'] + 1;
    return 'PT' . str_pad($next_id, 5, '0', STR_PAD_LEFT);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $patient_no = trim($_POST['patient_no']);
    $full_name = trim($_POST['full_name']);
    $age = intval($_POST['age']);
    $gender = trim($_POST['gender']);
    $ward = trim($_POST['ward']);
    $treatment_plan = trim($_POST['treatment_plan']);

    // Validate required fields
    if ($patient_no == '' || $full_name == '' || $ward == '' || $gender == '') {
        $msg = "<span style='color:red;'>Please fill all required fields.</span>";
    } else {
        // Prepare insert
        $stmt = $conn->prepare("INSERT INTO patients (patient_no, full_name, age, gender, ward, diagnosis, treatment_plan, doctor_name, nurse_name, admission_date, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
$stmt->bind_param("ssissssssi", $patient_no, $full_name, $age, $gender, $ward, $diagnosis, $treatment_plan, $doctor_name, $nurse_name, $user_id);

        if ($stmt->execute()) {
            $msg = "<span style='color:green;'>✅ Patient registered successfully.</span>";
            // Reset fields after success
            $full_name = $age = $gender = $ward = $treatment_plan = '';
            $patient_no = generatePatientNo($conn);
        } else {
            $msg = "<span style='color:red;'>❌ Error: " . $stmt->error . "</span>";
        }
    }
} else {
    $patient_no = generatePatientNo($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Patient</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    padding: 20px;
}
h2 {
    text-align: center;
    color: #1a73e8;
}
form {
    max-width: 500px;
    margin: 20px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}
input, select, textarea, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    background-color: #1a73e8;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background-color: #155ab6;
}
.msg {
    text-align: center;
    font-weight: bold;
}
</style>
</head>
<body>

<h2>🩺 Register New Patient</h2>

<div class="msg"><?php echo $msg; ?></div>

<form method="POST">
  <label>Patient Number</label>
  <input type="text" name="patient_no" value="<?php echo $patient_no; ?>" readonly><br>

  <label>Full Name</label>
  <input type="text" name="full_name" value="<?php echo $full_name ?? ''; ?>" placeholder="Full Name" required><br>

  <label>Age</label>
  <input type="number" name="age" value="<?php echo $age ?? ''; ?>" placeholder="Age"><br>

  <label>Gender</label>
  <select name="gender" required>
      <option value="">Select Gender</option>
      <option value="Male" <?php if(isset($gender) && $gender=='Male') echo 'selected'; ?>>Male</option>
      <option value="Female" <?php if(isset($gender) && $gender=='Female') echo 'selected'; ?>>Female</option>
  </select><br>

  <label>Assign to Ward</label>
  <select name="ward" required>
      <option value="">Select Ward</option>
      <option value="Critical" <?php if(isset($ward) && $ward=='Critical') echo 'selected'; ?>>Critical</option>
      <option value="Acute" <?php if(isset($ward) && $ward=='Acute') echo 'selected'; ?>>Acute</option>
      <option value="NICU" <?php if(isset($ward) && $ward=='NICU') echo 'selected'; ?>>NICU</option>
      <option value="Malnutrition" <?php if(isset($ward) && $ward=='Malnutrition') echo 'selected'; ?>>Malnutrition</option>
  </select><br>

  <label>Treatment Plan</label>
  <textarea name="treatment_plan" placeholder="Treatment Plan..."><?php echo $treatment_plan ?? ''; ?></textarea><br>

  <button type="submit">Register Patient</button>
</form>

</body>
</html>
