<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "forest_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM notifications ORDER BY created_at DESC LIMIT 20";
$result = $conn->query($sql);

$notifications = [];
while ($row = $result->fetch_assoc()) {
  $notifications[] = $row;
}

header('Content-Type: application/json');
echo json_encode($notifications);
?>
