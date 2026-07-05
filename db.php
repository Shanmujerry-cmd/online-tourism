<?php
$conn = mysqli_connect("localhost", "root", "", "tourism");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>