<?php
include 'config.php';
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>

<h2>Student Records</h2>

<input type="text" id="search" placeholder="Search by name or student ID">

<br><br>

<a href="add.php">Add New Student</a>
<br><br>

<div id="results">
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Attendance</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['id']); ?></td>
        <td><?php echo htmlspecialchars($row['student_id']); ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['course']); ?></td>
        <td><?php echo htmlspecialchars($row['attendance']); ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function () {
    let value = this.value;
    let xhr = new XMLHttpRequest();
    xhr.open("GET", "search.php?q=" + value, true);
    xhr.send();

    xhr.onload = function () {
        document.getElementById("results").innerHTML = this.responseText;
    };
});
</script>

</body>
</html>
