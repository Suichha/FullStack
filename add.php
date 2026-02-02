<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $attendance = $_POST['attendance'];

    $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, course, attendance) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $student_id, $name, $email, $course, $attendance);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add New Student</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    Attendance: <input type="number" name="attendance" required><br><br>

    <button type="submit">Save</button>
</form>

<br>
<a href="index.php">Back to list</a>

</body>
</html>
