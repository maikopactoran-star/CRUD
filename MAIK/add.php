<?php
include("db1.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $course = $_POST["course"];

    $sql = "INSERT INTO students (name, course) VALUES ('$name', '$course')";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<a href="add.php">Refresh</a>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <button type="submit">Save Student</button>
</form>

</body>
</html>