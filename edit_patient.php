<?php
session_start();
include("db.php");

// ✅ Access control
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ Check if `id` is provided
if (!isset($_GET['id'])) {
    die("❌ Error: Missing patient ID.");
}

$patient_id = intval($_GET['id']);

// ✅ Fetch patient data
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Patient not found.");
}

$patient = $result->fetch_assoc();

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $ward = $_POST['ward'];
    $dob = $_POST['dob'] ?: null;
    $admission_date = $_POST['admission_date'];
    $discharge_date = $_POST['discharge_date'] ?: null;
    $guardian_name = $_POST['guardian_name'] ?: null;
    $guardian_contact = $_POST['guardian_contact'] ?: null;
    $medical_notes = $_POST['medical_notes'] ?: null;

    // ✅ Handle photo upload
    $photo_path = $patient['photo'] ?? null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['photo']['tmp_name'];
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = "uploads/photos/patient_{$patient_id}." . $ext;
        if (!is_dir('uploads/photos')) mkdir('uploads/photos', 0777, true);
        move_uploaded_file($tmp_name, $photo_name);
        $photo_path = $photo_name;
    }

    // ✅ Handle medical file upload
    $file_path = $patient['medical_file'] ?? null;
    if (isset($_FILES['medical_file']) && $_FILES['medical_file']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['medical_file']['tmp_name'];
        $ext = pathinfo($_FILES['medical_file']['name'], PATHINFO_EXTENSION);
        $file_name = "uploads/files/patient_{$patient_id}." . $ext;
        if (!is_dir('uploads/files')) mkdir('uploads/files', 0777, true);
        move_uploaded_file($tmp_name, $file_name);
        $file_path = $file_name;
    }

    $update = $conn->prepare("
        UPDATE patients 
        SET full_name=?, gender=?, ward=?, dob=?, admission_date=?, discharge_date=?,
            guardian_name=?, guardian_contact=?, medical_notes=?, photo=?, medical_file=?
        WHERE id=?
    ");
    $update->bind_param(
        "sssssssssssi",
        $fullname, $gender, $ward, $dob, $admission_date, $discharge_date,
        $guardian_name, $guardian_contact, $medical_notes, $photo_path, $file_path, $patient_id
    );

    if ($update->execute()) {
        echo "<script>
            alert('✅ Patient updated successfully');
            window.location.href='patient_files.php';
        </script>";
        exit();
    } else {
        echo "<script>alert('❌ Update failed. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Patient - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body { font-family: "Poppins", sans-serif; background: linear-gradient(135deg, #e3f2fd, #bbdefb); margin: 0; padding: 0; }
header { background: linear-gradient(90deg, #1976d2, #42a5f5); color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
.container { width: 90%; max-width: 700px; margin: 40px auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 6px 14px rgba(0,0,0,0.1); animation: fadeIn 0.7s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
h2 { text-align: center; color: #1976d2; margin-bottom: 20px; }
label { font-weight: 600; display: block; margin-top: 10px; }
input, select, textarea { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 15px; margin-top: 5px; }
textarea { height: 80px; }
button { width: 100%; padding: 12px; background: #1976d2; color: white; border: none; border-radius: 6px; margin-top: 20px; font-size: 16px; cursor: pointer; transition: 0.3s; }
button:hover { background: #0d47a1; }
a.back { display: inline-block; margin-top: 15px; text-decoration: none; color: #1976d2; text-align: center; width: 100%; }
a.back:hover { text-decoration: underline; }
img.preview { max-width: 150px; margin-top: 10px; border-radius: 6px; }
</style>
</head>
<body>
<header>
    <h1>🩺 Edit Patient Record</h1>
</header>

<div class="container">
    <h2>Edit Details for <?= htmlspecialchars($patient['full_name'] ?? 'Unknown') ?></h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Full Name:</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($patient['full_name'] ?? '') ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male" <?= ($patient['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= ($patient['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
        </select>

        <label>Ward:</label>
        <select name="ward" required>
            <option value="Critical" <?= ($patient['ward'] == 'Critical') ? 'selected' : '' ?>>Critical</option>
            <option value="Acute" <?= ($patient['ward'] == 'Acute') ? 'selected' : '' ?>>Acute</option>
            <option value="NICU" <?= ($patient['ward'] == 'NICU') ? 'selected' : '' ?>>NICU</option>
            <option value="Malnutrition" <?= ($patient['ward'] == 'Malnutrition') ? 'selected' : '' ?>>Malnutrition</option>
        </select>

        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?= htmlspecialchars($patient['dob'] ?? '') ?>">

        <label>Admission Date:</label>
        <input type="date" name="admission_date" value="<?= htmlspecialchars($patient['admission_date'] ?? '') ?>" required>

        <label>Discharge Date:</label>
        <input type="date" name="discharge_date" value="<?= htmlspecialchars($patient['discharge_date'] ?? '') ?>">

        <label>Guardian Name:</label>
        <input type="text" name="guardian_name" value="<?= htmlspecialchars($patient['guardian_name'] ?? '') ?>">

        <label>Guardian Contact:</label>
        <input type="text" name="guardian_contact" value="<?= htmlspecialchars($patient['guardian_contact'] ?? '') ?>">

        <label>Medical Notes:</label>
        <textarea name="medical_notes"><?= htmlspecialchars($patient['medical_notes'] ?? '') ?></textarea>

        <label>Upload Photo:</label>
        <input type="file" name="photo" accept="image/*">
        <?php if(!empty($patient['photo'])): ?>
            <img src="<?= htmlspecialchars($patient['photo']) ?>" class="preview" alt="Patient Photo">
        <?php endif; ?>

        <label>Attach Medical File:</label>
        <input type="file" name="medical_file" accept=".pdf,.doc,.docx,.txt">
        <?php if(!empty($patient['medical_file'])): ?>
            <p><a href="<?= htmlspecialchars($patient['medical_file']) ?>" target="_blank">View Current File</a></p>
        <?php endif; ?>

        <button type="submit">💾 Save Changes</button>
    </form>

    <a href="patient_files.php" class="back">← Back to Patient Files</a>
</div>

</body>
</html>
