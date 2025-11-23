<?php
session_start();
include('../backend/db.php');

// ✅ Access control for doctors & nurses
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor', 'nurse'])) {
    echo "<p style='color:red;'>Access denied: you do not have permission to view this page.</p>";
    exit;
}

// Search filter
$search = $_GET['search'] ?? '';
$search_sql = $search ? " AND (full_name LIKE ? OR ward LIKE ?)" : "";

// Fetch patients ready for discharge
if ($search_sql) {
    $stmt = $conn->prepare("SELECT id, full_name, ward, status, photo FROM patients WHERE status='Ready for Discharge' $search_sql ORDER BY ward ASC");
    $search_param = "%$search%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query("SELECT id, full_name, ward, status, photo FROM patients WHERE status='Ready for Discharge' ORDER BY ward ASC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Clearance - Toto Ward</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f0f4ff;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #2b67f6;
    margin-bottom: 25px;
}
.search-box {
    text-align: center;
    margin-bottom: 20px;
}
.search-box input[type="text"] {
    width: 250px;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
.search-box button {
    padding: 8px 12px;
    border: none;
    background: #2b67f6;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}
.search-box button:hover { background: #184bcc; }

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
th { background: #2b67f6; color: #fff; }
tr:hover { background: #f1f5ff; }

img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #2b67f6;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 6px;
    color: white;
    font-size: 13px;
}
.status-Ready { background: #28a745; }
.status-Pending { background: #ffc107; }
.status-Admitted { background: #17a2b8; }

a.button {
    background: #2b67f6;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}
a.button:hover { background: #184bcc; }
</style>
</head>
<body>

<h1>✅ Patients Ready for Clearance</h1>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search by name or ward..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Search</button>
    </form>
</div>

<?php if ($res->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Ward</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($p = $res->fetch_assoc()): ?>
        <tr>
            <td>
                <?php if (!empty($p['photo'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($p['photo']) ?>" alt="Photo">
                <?php else: ?>
                    <img src="../assets/default_user.png" alt="Default Photo">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p['full_name']) ?></td>
            <td><?= htmlspecialchars($p['ward']) ?></td>
            <td>
                <span class="status-badge status-Ready"><?= htmlspecialchars($p['status']) ?></span>
            </td>
            <td>
                <a class="button" href="discharge.php?id=<?= $p['id'] ?>" 
                   onclick="return confirm('Are you sure you want to discharge this patient?')">Discharge</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center; margin-top:20px; color:#666;">No patients are ready for clearance.</p>
<?php endif; ?>

</body>
</html>
