<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "forest_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$title = "New Chainsaw Permit Submitted";
$message = "A user submitted a chainsaw permit on " . date("F j, Y g:i A");

$stmt = $conn->prepare("INSERT INTO notifications (title, message, created_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ss", $title, $message);

if ($stmt->execute()) {
  echo "Notification added.";
} else {
  echo "Error: " . $conn->error;
}
?>
