<?php
include 'connection.php';

if (isset($_POST['submit'])) {
    $id         = $_POST['id'] ?? "";
    $name       = $_POST['name'];
    $mobile_no  = $_POST['phonenumber'];
    $email      = $_POST['email'];
    $gender     = $_POST['gender'];
    $department = $_POST['department'];
    $address    = $_POST['address'];

    if ($id) {
        // Update existing student
        $sql = "UPDATE students_form 
                SET name='$name', mobile_no='$mobile_no', email='$email', gender='$gender', department='$department', address='$address'
                WHERE id=$id";
        $msg = "updated";
    } else {
        // Insert new student
        $sql = "INSERT INTO students_form (name, mobile_no, email, gender, department, address)
                VALUES ('$name', '$mobile_no', '$email', '$gender', '$department', '$address')";
        $msg = "registered";
    }

    if (mysqli_query($db, $sql)) {
        header("Location: succes.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>
