<?php
$conn = mysqli_connect("localhost", "root", "", "portfolio");

if (!$conn) {
    die("Connection failed");
}

echo "Connected successfully!";
?>