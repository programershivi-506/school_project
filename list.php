<?php include('../config.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>Students List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Roll No</th>
    <th>Address</th>
    <th>Image</th>
    <th>Subjects</th>
    <th>Action</th>
</tr>

<?php
$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['roll_no']; ?></td>
    <td><?php echo $row['address']; ?></td>

    <td>
        <img src="../uploads/<?php echo $row['image']; ?>" width="50">
    </td>

    <td>
        <?php
        $sid = $row['id'];

        $sub_query = "SELECT subjects.name 
                      FROM subjects 
                      JOIN student_subjects 
                      ON subjects.id = student_subjects.subject_id
                      WHERE student_subjects.student_id = $sid";

        $sub_result = mysqli_query($conn, $sub_query);

        while($sub = mysqli_fetch_assoc($sub_result)){
            echo $sub['name'] . ", ";
        }
        ?>
    </td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>