<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$full_name = $conn->real_escape_string($data["full_name"]);
$email = $conn->real_escape_string($data["email"]);
$subject = $conn->real_escape_string($data["subject"]);
$message = $conn->real_escape_string($data["message"]);

$sql = "INSERT INTO contact_messages (full_name, email, subject, message)
        VALUES ('$full_name', '$email', '$subject', '$message')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}

$conn->close();
?>