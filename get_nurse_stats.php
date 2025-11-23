<?php
include("db.php");
header('Content-Type: application/json');

$stats = [
  "totalPatients" => 0,
  "wardPatients" => 0,
  "newAdmissions" => 0,
  "discharged" => 0
];

$cols = [];
$res = $conn->query("SHOW COLUMNS FROM patients");
if ($res) while ($c = $res->fetch_assoc()) $cols[] = $c['Field'];

$colWard = in_array('ward', $cols) ? 'ward' : (in_array('wards', $cols) ? 'wards' : null);
$colAdmission = in_array('admission_date', $cols) ? 'admission_date' : (in_array('date_admitted', $cols) ? 'date_admitted' : null);
$colDischarge = in_array('discharge_date', $cols) ? 'discharge_date' : (in_array('date_discharged', $cols) ? 'date_discharged' : null);

$today = date('Y-m-d');

$q = $conn->query("SELECT COUNT(*) AS c FROM patients");
if ($q) $stats['totalPatients'] = $q->fetch_assoc()['c'] ?? 0;

session_start();
$ward = $_SESSION['ward'] ?? null;

if ($ward && $colWard) {
  $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE LOWER($colWard)=LOWER(?)");
  $stmt->bind_param('s', $ward);
  $stmt->execute();
  $stats['wardPatients'] = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
  $stmt->close();
}

if ($colAdmission) {
  $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE DATE($colAdmission)=?");
  $stmt->bind_param('s', $today);
  $stmt->execute();
  $stats['newAdmissions'] = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
  $stmt->close();
}

if ($colDischarge) {
  $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM patients WHERE DATE($colDischarge)=?");
  $stmt->bind_param('s', $today);
  $stmt->execute();
  $stats['discharged'] = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
  $stmt->close();
}

echo json_encode($stats);
?>
