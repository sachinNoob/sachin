<?php
session_start();
require_once "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userid = trim($_POST["userid"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM admin_dtl WHERE userid = '$userid' AND password = '$password'";

    $result = $conn->query($sql);

    if ($result->num_rows === 1) {

        $user_data = $result->fetch_assoc();
        echo $user_data['userid'];

        if ($user_data['isadmin']) {
            $_SESSION['admin'] = $user_data['userid'];


            header("Location: admin.php");
        } else {
            header("location:profile.php");
        }


    } else {
        echo "<h2>Login Error</h2>";
        echo "<p>Invalid username or password.</p>";
    }

    $conn->close();
}
?>