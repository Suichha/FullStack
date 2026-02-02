<?php
include 'config.php';

$q = "%" . $_GET['q'] . "%";

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE name LIKE ? OR student_id LIKE ?"
);
$stmt->bind_param("ss", $q, $q);
$stmt->execute();
$result = $stmt->get_result();
?>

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
