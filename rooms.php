<!-- rooms.php -->

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST['student_name'];
    $room_type = $_POST['room_type'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $persons = $_POST['persons'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO room_bookings 
            (student_name, room_type, booking_date, booking_time, persons, notes)
            VALUES 
            ('$student_name', '$room_type', '$booking_date', '$booking_time', '$persons', '$notes')";

    if ($conn->query($sql) === TRUE) {
        $success = "✅ تم تسجيل الحجز بنجاح!";
    } else {
        $error = "حدث خطأ: " . $conn->error;
    }
}
?>