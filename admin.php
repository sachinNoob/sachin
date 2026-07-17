<?php

require_once "db_conn.php";

require_once "projectinfo.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            margin: 50px;
            background: #0f172a;
            color: white;
        }

        .allcont {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 50px;
        }

        /* Form */

        form {
            width: 420px;
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2937;
            font-size: 28px;
            letter-spacing: 1px;
        }

        div {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4b5563;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            transition: .3s;
            background: #fafafa;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* Project List */

        .lists {
            width: 500px;
        }

        ul {
            padding: 0;
        }

        .listsprojects {
            list-style: none;
            margin-bottom: 18px;
        }

        .projectlist {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 12px;
            padding: 18px 20px;
            border-left: 5px solid #2563eb;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .06);
            transition: .3s;
        }

        .projectlist:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, .12);
        }

        .projectlist p {
            font-size: 17px;
            font-weight: 600;
            color: #1f2937;
        }

        /* Buttons */

        .btn {
            display: flex;
            gap: 10px;
        }

        .btn div {
            margin: 0;
        }

        .btn button {
            width: 90px;
            padding: 9px 0;
            font-size: 14px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn button:first-child {
            background: #0d6efd;
        }

        .btn button:first-child:hover {
            background: #0b5ed7;
        }

        .btn button:last-child {
            background: #dc3545;
        }

        .btn button:last-child:hover {
            background: #bb2d3b;
        }
    </style>
</head>

<body>
    <div class="allcont">
        <div>
            <form action="projectform_process.php" method="post">
                <h2>Project Form</h2>

                <div>
                    <label>Project Name:</label>
                    <input type="text" name="project_name" placeholder="Project Name">
                </div>

                <div>
                    <label>Project Link:</label>
                    <input type="text" name="project_link" placeholder="Project Link">
                </div>

                <div>
                    <label>GitHub Link:</label>
                    <input type="text" name="github_link" placeholder="GitHub Link">
                </div>

                <div>
                    <label>Description:</label>
                    <input type="text" name="description" placeholder="Description">
                </div>

                <button type="submit">Submit</button>
            </form>
        </div>
        <div>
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
                                        <button
                                            onclick="window.location.href='editform.php?post_id=<?php echo $row['id']; ?>'">Edit</button>
                                    </div>
                                    <div>
                                        <button
                                            onclick="window.location.href='delete_project_process.php?post_id=<?php echo $row['id']; ?>'">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </li>


                        <?php
                    }

                    ?>

                </ul>
            </div>
        </div>

    </div>

</body>

</html>