<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        div {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            border-color: #007BFF;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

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

</body>
</html>