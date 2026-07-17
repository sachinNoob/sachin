<?php
require_once "db_conn.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $project_name = $_POST["project_name"];
    $project_link = $_POST["project_link"];
    $github_link = $_POST["github_link"];
    $description = $_POST["description"];
    $post_id = $_POST['post_id'];
    
    $sql = "UPDATE project SET project_name='$project_name',project_link='$project_link',Github_link='$github_link',description='$description'  WHERE  id=$post_id";



    if ($conn->query($sql) === TRUE) {
        header("location: listproject.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>