<?php

function fetchproject()
{
    require "db_conn.php";

    $sql = "SELECT * FROM project";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        return $result;
    } else {
        echo "0 results";
    }
}
$conn->close();
?>