<?php
include 'connection.php'; 

$sql = "SELECT id, name, mobile_no, email, gender, department, address FROM students_form";
$result = mysqli_query($db, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Students</title>
    <style>
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Registered Students</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Mobile No</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Department</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['mobile_no']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['gender']."</td>
                        <td>".$row['department']."</td>
                        <td>".$row['address']."</td>
                        <td><a href='edit.php?id=".$row['id']."'>Edit</a></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No students registered yet.</td></tr>";
        }
        ?>
    </table>
    <a href = "register.php">Back to Register</a><br><br>
   
</body>
</html>
