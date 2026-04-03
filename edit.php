<?php
include('../config.php');

$id = $_GET['id'];

// student data fetch
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">

    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>

    Roll No: <input type="text" name="roll" value="<?php echo $row['roll_no']; ?>"><br><br>

    Address: <input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>

    <button type="submit" name="update">Update</button>

</form>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $address = $_POST['address'];

    mysqli_query($conn, "UPDATE students 
        SET name='$name', roll_no='$roll', address='$address' 
        WHERE id=$id");

    header("Location: list.php");
}
?>

</body>
</html>