<?php
include('../config.php');

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM students WHERE id=$id");
mysqli_query($conn, "DELETE FROM student_subjects WHERE student_id=$id");

header("Location: list.php");
?>