<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $course = $_POST['course'];

    $conn->query("UPDATE students SET name='$name', course='$course' WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $row['name']; ?>" required><br><br>
    Course: <input type="text" name="course" value="<?= $row['course']; ?>" required><br><br>

    <button name="update">Update</button>
</form>

</body>
</html>
