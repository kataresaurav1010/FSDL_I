<?php
include 'db.php';

$fname = $_POST['first_name'];
$lname = $_POST['last_name'];
$roll = $_POST['roll_no'];
$pass = $_POST['password'];
$cpass = $_POST['confirm_password'];
$contact = $_POST['contact'];

// Validation
if ($pass != $cpass) {
    echo "Passwords do not match!";
    exit();
}

// Insert Query
$sql = "INSERT INTO students (first_name, last_name, roll_no, password, contact)
        VALUES ('$fname', '$lname', '$roll', '$pass', '$contact')";

if (mysqli_query($conn, $sql)) {
    echo "Student Registered Successfully! <br><a href='index.php'>Go Back</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>