<?php
require_once "db_conn.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["username"];
    $role = $_POST["role"];
    $bio = $_POST["bio"];



    $sql = "INSERT INTO users (Name,Role,Bio)VALUES ('$name','$role','$bio')";



    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();

}
?>