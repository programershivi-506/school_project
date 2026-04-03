<?php include('config.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Search Students</h2>

<form method="GET">

    Search: <input type="text" name="search"><br><br>

    Address:
    <select name="address">
        <option value="">All</option>
        <?php
        $res = mysqli_query($conn, "SELECT DISTINCT address FROM students");
        while($a = mysqli_fetch_assoc($res)){
            echo "<option value='".$a['address']."'>".$a['address']."</option>";
        }
        ?>
    </select><br><br>

    <h3>Select Subjects</h3>

    <?php
    $subjects = mysqli_query($conn, "SELECT * FROM subjects");
    while($sub = mysqli_fetch_assoc($subjects)){
    ?>
        <input type="checkbox" name="subjects[]" value="<?php echo $sub['id']; ?>">
        <?php echo $sub['name']; ?><br>
    <?php } ?>

    <br>
    <button type="submit">Search</button>

</form>

<hr>

<?php
if(isset($_GET['search']) || isset($_GET['address']) || isset($_GET['subjects'])){

    $search = $_GET['search'];
    $address = $_GET['address'];

    $query = "SELECT * FROM students WHERE 1";

    if(!empty($search)){
        $query .= " AND (name LIKE '%$search%' OR roll_no LIKE '%$search%')";
    }

    if(!empty($address)){
        $query .= " AND address='$address'";
    }

    $result = mysqli_query($conn, $query);

    echo "<table border='1' cellpadding='10'>
    <tr>
    <th>Name</th>
    <th>Roll No</th>
    <th>Address</th>
    <th>Subjects</th>
    </tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['roll_no']."</td>";
        echo "<td>".$row['address']."</td>";

        echo "<td>";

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

        echo "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>