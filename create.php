<?php include 'db.php'; ?>

<?php
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO students (name, course) VALUES('$name', '$course')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create</title>
</head>
<body>

<h2>Add New Student</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Course: <input type="text" name="course" required><br><br>

    <button type="submit" name="save">Save</button>
</form>

</body>
</html>
