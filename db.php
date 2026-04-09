<?php
$conn = mysqli_connect("localhost", "root", "", "fsd_lab");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>