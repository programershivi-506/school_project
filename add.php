<?php include('../config.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST" enctype="multipart/form-data">

    Name: <input type="text" name="name" required><br><br>

    Roll No: <input type="text" name="roll_no" required><br><br>

    Address: <input type="text" name="address" required><br><br>

    Image: <input type="file" name="image"><br><br>

    <h3>Select Subjects</h3>

    <?php
    $subject_query = "SELECT * FROM subjects";
    $subjects = mysqli_query($conn, $subject_query);

    while($sub = mysqli_fetch_assoc($subjects)){
    ?>
        <input type="checkbox" name="subjects[]" value="<?php echo $sub['id']; ?>">
        <?php echo $sub['name']; ?><br>
    <?php } ?>

    <br>
    <button type="submit" name="submit">Add Student</button>

</form>

<?php
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $roll = $_POST['roll_no'];
    $address = $_POST['address'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$image);

    // insert student
    $query = "INSERT INTO students (name, roll_no, address, image)
              VALUES ('$name', '$roll', '$address', '$image')";

    mysqli_query($conn, $query);

    // last inserted id
    $student_id = mysqli_insert_id($conn);

    // insert subjects
    if(isset($_POST['subjects'])){
        foreach($_POST['subjects'] as $subject_id){
            mysqli_query($conn, "INSERT INTO student_subjects (student_id, subject_id)
                                 VALUES ($student_id, $subject_id)");
        }
    }

    echo "<p style='color:green;'>Student Added Successfully!</p>";
}
?>

</body>
</html>