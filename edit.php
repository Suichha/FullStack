<?php
include 'config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $attendance = $_POST['attendance'];

    $update = $conn->prepare(
        "UPDATE students SET student_id=?, name=?, email=?, course=?, attendance=? WHERE id=?"
    );
    $update->bind_param("ssssii", $student_id, $name, $email, $course, $attendance, $id);
    $update->execute();

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" value="<?php echo htmlspecialchars($student['student_id']); ?>" required><br><br>
    Name: <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>
    Email: <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>
    Course: <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required><br><br>
    Attendance: <input type="number" name="attendance" value="<?php echo htmlspecialchars($student['attendance']); ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="index.php">Back</a>

</body>
</html>
