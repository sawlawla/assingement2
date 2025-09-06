<?php
include 'connection.php';

if (!isset($_GET['id'])) {
    die("No student selected!");
}

$id = $_GET['id'];


$sql = "SELECT * FROM students_form WHERE id = $id";
$result = mysqli_query($db, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Student not found!");
}

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    <form action="update.php" method="post">
        
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Student's Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

        <label>Mobile No.:</label>
        <input type="number" name="phonenumber" value="<?php echo $row['mobile_no']; ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="male" <?php if($row['gender']=='male') echo "checked"; ?>> Male
        <input type="radio" name="gender" value="female" <?php if($row['gender']=='female') echo "checked"; ?>> Female<br><br>

        <label>Department:</label>
        <select name="department" required>
            <option value="english" <?php if($row['department']=='english') echo "selected"; ?>>English</option>
            <option value="computer" <?php if($row['department']=='computer') echo "selected"; ?>>Computer</option>
            <option value="business" <?php if($row['department']=='business') echo "selected"; ?>>Business</option>
        </select><br><br>

        <label>Address:</label><br>
        <textarea name="address" rows="3" cols="40" required><?php echo $row['address']; ?></textarea><br><br>

        <input type="submit" name="update" value="Update">
        <br><br>
        <a href="viewresult.php">Back to Student List</a><br><br>
        <a href="index.php">Back to the Register</a>
    </form>
</body>
</html>
