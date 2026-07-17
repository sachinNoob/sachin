<?php
require_once "db_conn.php";

require_once "projectinfo.php";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list project</title>

    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .lists {
            width: 400px;
            margin: 0 auto;
        }

        ul {
            padding: 0;
            margin: 0;
        }

        .listsprojects {
            list-style: none;
            margin-bottom: 10px;
        }

        .projectlist {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .projectlist p {
            margin: 0;
            font-size: 16px;
            font-weight: 500;
        }

        .btn {
            display: flex;
            gap: 8px;
        }

        .btn button {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-size: 14px;
        }

        .btn button:first-child {
            background-color: #007bff;
        }

        .btn button:last-child {
            background-color: #dc3545;
        }

        .btn button:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="lists">
        <ul type="none">
            <?php

            $result = fetchproject();
            while ($row = $result->fetch_assoc()) {

                ?>

                <li class="listsprojects">
                    <div class="projectlist">
                        <div>
                            <p>
                                <?php
                                echo $row["project_name"];
                                ?>
                            </p>
                        </div>
                        <div class="btn">
                            <div>
                                <button onclick="window.location.href='editform.php?post_id=<?php echo $row['id']; ?>'">Edit</button>
                            </div>
                            <div>
                                <button onclick="window.location.href='delete_project_process.php?post_id=<?php echo $row['id']; ?>'">Delete</button>
                            </div>
                        </div>
                    </div>
                </li>


                <?php
            }

            ?>

        </ul>
    </div>
</body>

</html>