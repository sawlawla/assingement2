<?php
include 'connection.php';

$name = $mobile_no = $email = $gender = $department = $address = "";
$id = null;

// If editing (check for ?id= in URL)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM students_form WHERE id = $id";
    $result = mysqli_query($db, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("Student not found!");
    }

    $row = mysqli_fetch_assoc($result);
    $name       = $row['name'];
    $mobile_no  = $row['mobile_no'];
    $email      = $row['email'];
    $gender     = $row['gender'];
    $department = $row['department'];
    $address    = $row['address'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? "Edit Student" : "Register Student"; ?></title>
</head>
<body>
    <h1><?php echo $id ? "Edit Student" : "Register Student"; ?></h1>

    <form action="<?php echo $id ? 'update.php' : 'submit.php'; ?>" method="post">
        <?php if ($id): ?>
            <!-- Hidden ID for editing -->
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <label>Student's Name:</label>
        <input type="text" name="name" value="<?php echo $name; ?>" required><br><br>

        <label>Mobile No.:</label>
        <input type="number" name="phonenumber" value="<?php echo $mobile_no; ?>" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $email; ?>" required><br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="male" <?php if($gender=='male') echo "checked"; ?>> Male
        <input type="radio" name="gender" value="female" <?php if($gender=='female') echo "checked"; ?>> Female<br><br>

        <label>Department:</label>
        <select name="department" required>
            <option value="">-- Select Department --</option>
            <option value="english" <?php if($department=='english') echo "selected"; ?>>English</option>
            <option value="computer" <?php if($department=='computer') echo "selected"; ?>>Computer</option>
            <option value="business" <?php if($department=='business') echo "selected"; ?>>Business</option>
        </select><br><br>

        <label>Address:</label><br>
        <textarea name="address" rows="3" cols="40" required><?php echo $address; ?></textarea><br><br>

        <input type="submit" name="submit" value="<?php echo $id ? 'Update' : 'Register'; ?>">
        <br><br>
        <a href="viewresult.php">View the Student List</a>
    </form>
</body>
</html>
