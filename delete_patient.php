<?php
session_start();
include("db.php");

// ✅ 1. Access control
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// ✅ 2. Ensure request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: patient_files.php?error=invalid_request");
    exit();
}

$patient_id = intval($_POST['id']);

// ✅ 3. Verify patient exists
$check = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$check->bind_param("i", $patient_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('❌ Patient not found.'); window.location.href='patient_files.php';</script>";
    exit();
}

// ✅ 4. Delete patient record
$delete = $conn->prepare("DELETE FROM patients WHERE id = ?");
$delete->bind_param("i", $patient_id);

if ($delete->execute()) {
    echo "<script>alert('✅ Patient record deleted successfully.'); window.location.href='patient_files.php';</script>";
} else {
    echo "<script>alert('❌ Error deleting patient record.'); window.location.href='patient_files.php';</script>";
}

$delete->close();
$conn->close();
?>
