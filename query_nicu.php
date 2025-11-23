<?php
// Simple utility to show rows from patients where ward = 'NICU'
// Usage: open http://localhost/Totoward/backend/query_nicu.php in your browser

require_once __DIR__ . '/db.php';

// Prepare statement to avoid injection and handle unexpected ward values
$ward = 'NICU';
$sql = "SELECT * FROM patients WHERE ward = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param('s', $ward);
    if ($stmt->execute()) {
        // get_result() may not be available on some PHP/mysqlnd setups; handle gracefully
        if (method_exists($stmt, 'get_result')) {
            $result = $stmt->get_result();
        } else {
            $result = false;
        }

        // Start HTML output
        echo '<!doctype html><html><head><meta charset="utf-8"><title>Patients in NICU</title>';
        echo '<style>table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:6px}</style>';
        echo '</head><body>';
        echo '<h1>Patients in NICU</h1>';

        if ($result === false) {
            echo '<p>Query executed but result fetching is not supported by this PHP MySQL driver on this environment.</p>';
            echo '</body></html>';
            $stmt->close();
            $conn->close();
            exit;
        }
        if ($result->num_rows > 0) {
            echo "<table><thead><tr>";
            // Print headers from result fields
            $fields = $result->fetch_fields();
            foreach ($fields as $f) {
                echo '<th>' . htmlspecialchars($f->name) . '</th>';
            }
            echo "</tr></thead><tbody>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($fields as $f) {
                    $col = $f->name;
                    echo '<td>' . htmlspecialchars((string)($row[$col] ?? '')) . '</td>';
                }
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No rows found in patients where ward='NICU'.</p>";
        }
        echo "</body></html>";
    } else {
        echo "Query execute failed: " . htmlspecialchars($stmt->error);
    }
    $stmt->close();
} else {
    echo "Prepare failed: " . htmlspecialchars($conn->error);
}

$conn->close();
