<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple CRUD - READ</title>
</head>
<body>

<h2>Simple CRUD System</h2>

<a href="create.php">Add New Record</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM students");

    while($row = $result->fetch_assoc()):
    ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['course']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this record?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
