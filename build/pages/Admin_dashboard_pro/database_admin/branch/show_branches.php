<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

$sql = 'SELECT id, branch_name, location, created_at, added_by FROM branches ORDER BY id DESC';
$result = $conn->query($sql);
$branches = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $branches[] = $row;
    }
}
$conn->close();
echo json_encode(['success' => true, 'branches' => $branches]);
?> 