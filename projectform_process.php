<?php
require_once "db_conn.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $project_name = $_POST["project_name"];
   $project_link = $_POST["project_link"];
   $github_link = $_POST["github_link"];
   $description = $_POST["description"];



    $sql = "INSERT INTO project (project_name,project_link,Github_link,description)VALUES ('$project_name','$project_link','$github_link','description')";



    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();

}
?>