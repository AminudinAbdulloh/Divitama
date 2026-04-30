<?php
$mysqli = new mysqli("localhost", "root", "root", "divitama_db");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$result = $mysqli->query("SELECT id, features_json FROM services WHERE features_json LIKE '\"[%' OR features_json LIKE '\\\"%'");

$count = 0;
while ($row = $result->fetch_assoc()) {
    $decoded = json_decode($row['features_json'], true);
    if (is_string($decoded)) {
        // Prepare statement to update
        $stmt = $mysqli->prepare("UPDATE services SET features_json = ? WHERE id = ?");
        $stmt->bind_param("si", $decoded, $row['id']);
        $stmt->execute();
        $stmt->close();
        $count++;
    }
}

echo "Fixed $count rows.\n";
$mysqli->close();
