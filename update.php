<?php
include 'connection.php';

if (isset($_POST['update'])) {
    $id         = $_POST['id'];
    $name       = $_POST['name'];
    $mobile_no  = $_POST['phonenumber'];
    $email      = $_POST['email'];
    $gender     = $_POST['gender'];
    $department = $_POST['department'];
    $address    = $_POST['address'];

    $sql = "UPDATE students_form 
            SET name='$name', mobile_no='$mobile_no', email='$email', gender='$gender', department='$department', address='$address'
            WHERE id=$id";

    if (mysqli_query($db, $sql)) {
        header("Location: viewresult.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($db);
    }
}
?>
