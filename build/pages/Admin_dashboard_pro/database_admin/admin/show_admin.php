<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

$sql = 'SELECT id, username FROM admins ORDER BY id DESC';
$result = $conn->query($sql);
$admins = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
}
$conn->close();
echo json_encode(['success' => true, 'admins' => $admins]);
?> 