<?php
// backend/add_patient.php
// Accepts POST from ward forms and inserts a patient record, then redirects back to the ward.
include('db.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Friendly note for direct GET requests
    echo "This endpoint accepts POST requests from the ward pages. Submit the Add Patient form from the ward page.";
    exit;
}

$fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : (isset($_POST['full_name']) ? trim($_POST['full_name']) : '');
$age = isset($_POST['age']) ? intval($_POST['age']) : 0;
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$disease = isset($_POST['disease']) ? trim($_POST['disease']) : '';
$ward = isset($_POST['ward']) ? trim($_POST['ward']) : '';
$doctor = isset($_POST['doctor_assigned']) ? trim($_POST['doctor_assigned']) : '';

// Normalize ward filename for redirect
$wardFile = strtolower(preg_replace('/[^a-z0-9_\-]/i', '', $ward));
if ($wardFile === '') $wardFile = 'acute';

if (!$conn) {
    header('Location: ../wards/' . $wardFile . '.php?error=' . urlencode('Database connection failed'));
    exit;
}

// Detect actual columns and build a safe INSERT based on the real schema
$res = $conn->query("SHOW COLUMNS FROM patients");
$existing = [];
while ($c = $res->fetch_assoc()) {
    $existing[] = $c['Field'];
}

// Map logical names to actual table columns
$col_fullname = in_array('fullname', $existing) ? 'fullname' : (in_array('full_name', $existing) ? 'full_name' : (in_array('name', $existing) ? 'name' : null));
$col_age = in_array('age', $existing) ? 'age' : null;
$col_gender = in_array('gender', $existing) ? 'gender' : null;
$col_disease = in_array('disease', $existing) ? 'disease' : (in_array('diagnosis', $existing) ? 'diagnosis' : null);
$col_ward = in_array('ward', $existing) ? 'ward' : null;
$col_doctor = in_array('doctor_assigned', $existing) ? 'doctor_assigned' : (in_array('doctor_name', $existing) ? 'doctor_name' : null);
$col_admission = in_array('admission_date', $existing) ? 'admission_date' : (in_array('date_admitted', $existing) ? 'date_admitted' : null);

$insertCols = [];
$placeholders = [];
$values = [];
$types = '';

if ($col_fullname) { $insertCols[] = $col_fullname; $placeholders[]='?'; $types .= 's'; $values[] = $fullname; }
if ($col_age) { $insertCols[] = $col_age; $placeholders[]='?'; $types .= 'i'; $values[] = $age; }
if ($col_gender) { $insertCols[] = $col_gender; $placeholders[]='?'; $types .= 's'; $values[] = $gender; }
if ($col_disease) { $insertCols[] = $col_disease; $placeholders[]='?'; $types .= 's'; $values[] = $disease; }
if ($col_ward) { $insertCols[] = $col_ward; $placeholders[]='?'; $types .= 's'; $values[] = $wardFile; }
if ($col_doctor) { $insertCols[] = $col_doctor; $placeholders[]='?'; $types .= 's'; $values[] = $doctor; }
if ($col_admission) { $insertCols[] = $col_admission; $placeholders[] = 'NOW()'; }

if (empty($insertCols)) {
    header('Location: ../wards/' . $wardFile . '.php?error=' . urlencode('No matching columns in patients table'));
    exit;
}

$sql = 'INSERT INTO patients (' . implode(',', $insertCols) . ') VALUES (' . implode(',', $placeholders) . ')';
$stmt = $conn->prepare($sql);
if (!$stmt) {
    header('Location: ../wards/' . $wardFile . '.php?error=' . urlencode('Database prepare failed'));
    exit;
}

if (!empty($values)) {
    // bind params dynamically
    $bind_names = [];
    $bind_names[] = $types;
    for ($i=0; $i<count($values); $i++) {
        $bind_names[] = &$values[$i];
    }
    call_user_func_array(array($stmt, 'bind_param'), $bind_names);
}

if ($stmt->execute()) {
    header('Location: ../wards/' . $wardFile . '.php?success=' . urlencode('Patient added successfully'));
    exit;
} else {
    
    header('Location: ../wards/' . $wardFile . '.php?error=' . urlencode('Failed to add patient'));
    exit;
}

?>


