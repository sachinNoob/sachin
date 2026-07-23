<?php
require_once "db_conn.php";
require_once "projectinfo.php";
?>
<?php
session_start();

if (!isset($_SESSION["admin"])) {

    header("Location: login.php");
    exit();

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <style>
       

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #0b0f19;
            color: #f1f5f9;
            min-height: 100vh;
            padding: 120px 5% 60px 5%;
        }

        header {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            background: rgba(11, 15, 25, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #fff;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .login-btn,
        .register-btn {
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .login-btn {
            color: #94a3b8;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.02);
        }

        .login-btn:hover {
            color: #fff;
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }

        .login-btn:active,
        .register-btn:active,
        .btn button:active,
        form button:active {
            transform: scale(0.96);
        }

        .register-btn {
            color: #fff;
            background: #22c55e;
            border: 1px solid transparent;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.15);
        }

        .register-btn:hover {
            background: #16a34a;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.25);
        }

        .allcont {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            max-width: 1300px;
            margin: 40px auto 0 auto;
            gap: 50px;
        }

        .form-wrapper {
            position: sticky;
            top: 120px;
            width: 420px;
        }

        form,
        .lists {
            background: #111827;
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        form {
            width: 100%;
        }

        .lists {
            width: 550px;
        }

        h2 {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 25px;
            text-align: center;
        }

        div {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #94a3b8;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            font-size: 15px;
            color: #fff;
            background: #1f2937;
            transition: all 0.2s ease;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #1f2937;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: #3b82f6;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        button:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        ul {
            list-style: none;
        }

        .listsprojects {
            margin-bottom: 16px;
        }

        .projectlist {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1f2937;
            border-radius: 14px;
            padding: 18px 20px;
            border-left: 5px solid #3b82f6;
            transition: all 0.2s ease;
        }

        .projectlist:hover {
            transform: translateY(-3px);
            background: #243042;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .projectlist p {
            font-size: 16px;
            font-weight: 600;
            color: #f8fafc;
        }

        .btn {
            display: flex;
            gap: 10px;
        }

        .btn button {
            width: 85px;
            padding: 9px 0;
            font-size: 14px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn button:first-child {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .btn button:first-child:hover {
            background: #3b82f6;
            color: #fff;
        }

        .btn button:last-child {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn button:last-child:hover {
            background: #ef4444;
            color: #fff;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            transition: .3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 8px rgba(79, 70, 229, .2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .save-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #4f46e5;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .save-btn:hover {
            background: #3730a3;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-content {
            width: 500px;
            max-width: 90%;
            background: rgba(11, 15, 25, 0.8);
            padding: 30px;
            border-radius: 15px;
            position: relative;
            animation: popup .25s ease;
        }

        @keyframes popup {
            from {
                opacity: 0;
                transform: scale(.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .close {
            position: absolute;
            right: 18px;
            top: 12px;
            font-size: 28px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Admin Page</div>
        <nav>
            <a class="login-btn" href="logout_process.php">LOG OUT</a>
        </nav>
    </header>

    <div class="allcont">
        <!-- Sticky Form Wrapper Component -->
        <div class="form-wrapper">
            <form action="projectform_process.php" method="post">
                <h2>Project Form</h2>
                <div>
                    <label>Project Name:</label>
                    <input type="text" name="project_name" placeholder="Project Name" required>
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

        <!-- Scrollable Project List -->
        <div class="lists">
            <h2>Project Collection</h2>
            <ul>
                <?php
                $result = fetchproject();
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <li class="listsprojects">
                        <div class="projectlist">
                            <p><?php echo htmlspecialchars($row["project_name"]); ?></p>
                            <div class="btn">
                                <button class="editBtn" onclick="openEdit(<?php echo $row['id']; ?>)">
                                    Edit
                                </button>
                                <button
                                    onclick="if(confirm('Delete project?')) window.location.href='delete_project_process.php?post_id=<?php echo $row['id']; ?>'">Delete</button>
                            </div>
                        </div>
                    </li>
                    <?php
                }
                ?>
            </ul>
        </div>
    </div>


    <!-- Edit Modal Box Layer -->
    <div class="modal" id="editModal">
        <div class="modal-content">

            <span class="close" onclick="closeEdit()">&times;</span>

            <h2>Edit Project</h2>

            <form id="editForm" action="editform_process.php" method="post">

                <input type="hidden" name="post_id" id="edit_post_id">

                <div class="form-group">
                    <label for="edit_project_name">Project Name</label>
                    <input type="text" name="project_name" id="edit_project_name" placeholder="Enter project name"
                        required>
                </div>

                <div class="form-group">
                    <label for="edit_project_link">Project Link</label>
                    <input type="url" name="project_link" id="edit_project_link" placeholder="https://example.com">
                </div>

                <div class="form-group">
                    <label for="edit_github_link">GitHub Link</label>
                    <input type="url" name="github_link" id="edit_github_link"
                        placeholder="https://github.com/username/repository">
                </div>

                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea name="description" id="edit_description" rows="4"
                        placeholder="Write a short description..."></textarea>
                </div>

                <button type="submit" class="save-btn">
                    Save Changes
                </button>

            </form>

        </div>
    </div>

    <script>
        function openEdit(id) {

            // Show popup
            document.getElementById("editModal").style.display = "flex";

            // Load project data
            fetch("get_project.php?id=" + id)
                .then(response => response.json())
                .then(data => {

                    document.getElementById("edit_post_id").value = data.id;
                    document.getElementById("edit_project_name").value = data.project_name;
                    document.getElementById("edit_project_link").value = data.project_link;
                    document.getElementById("edit_github_link").value = data.github_link;
                    document.getElementById("edit_description").value = data.description;

                });
        }

        function closeEdit() {

            document.getElementById("editModal").style.display = "none";

        }

        window.onclick = function (e) {

            const modal = document.getElementById("editModal");

            if (e.target === modal) {

                closeEdit();

            }

        };
    </script>
</body>

</html>