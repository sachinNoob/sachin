<?php

require_once 'db_conn.php'; 

if (isset($_GET['post_id'])) {

    $post_id = $_GET['post_id'];

    $sql = "DELETE FROM project WHERE id=$post_id";

    if ($conn->query($sql) === TRUE) {
        header("location: listproject.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}
?>