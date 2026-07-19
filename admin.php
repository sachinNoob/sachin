<?php
require_once "db_conn.php";
require_once "projectinfo.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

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

        .login-btn, .register-btn {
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

        .login-btn:active, .register-btn:active, .btn button:active, form button:active {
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

        form, .lists {
            background: #111827;
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 32px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        form { width: 100%; }
        .lists { width: 550px; }

        h2 {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 25px;
            text-align: center;
        }

        div { margin-bottom: 16px; }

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

        ul { list-style: none; }
        .listsprojects { margin-bottom: 16px; }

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

        .btn { display: flex; gap: 10px; }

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

        /* ==========================================================================
           UPGRADED MODERN POPUP SYSTEM STYLING
           ========================================================================== */
        .modal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(3, 7, 18, 0);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: background-color 0.35s ease, backdrop-filter 0.35s ease;
        }

        /* Smooth glass blur background activation */
        .modal.active {
            background: rgba(4, 7, 16, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        /* Clean panel surface layout controls */
        .modal-content {
            width: 440px;
            max-width: 92%;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 36px;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            transform: scale(0.94) translateY(-20px);
            opacity: 0;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.25s ease;
        }

        .modal.active .modal-content {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        /* Distinct Popup Form Headers */
        .modal-content h2 {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 28px;
            text-align: left;
            position: relative;
        }

        .modal-content h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 36px;
            height: 3px;
            background: #3b82f6;
            border-radius: 2px;
        }

        /* Clean scope structures inside inner forms */
        .modal-content form {
            width: 100%;
            background: transparent;
            padding: 0;
            border: none;
            box-shadow: none;
        }

        .modal-content div {
            margin-bottom: 18px;
        }

        .modal-content label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.3px;
        }

        /* Premium input styling inside popups */
        .modal-content input {
            width: 100%;
            padding: 12px 16px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .modal-content input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #1e293b;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.25);
        }

        /* Submission modifications inside custom popups */
        .modal-content button[type="submit"] {
            width: 100%;
            padding: 13px;
            margin-top: 10px;
            background: #3b82f6;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .modal-content button[type="submit"]:hover {
            background: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        /* Clean exit system mark formatting */
        .close {
            position: absolute;
            top: 24px;
            right: 24px;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color: #64748b;
            transition: all 0.2s ease;
            width: 28px;
            height: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.03);
        }

        .close:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">Admin Page</div>
        <nav>
            <a class="login-btn" onclick="openLogin()">Login</a>
            <a class="register-btn" onclick="openRegister()">Registration</a>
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
                                <button onclick="openEdit(<?php echo $row['id']; ?>)">Edit</button>
                                <button onclick="if(confirm('Delete project?')) window.location.href='delete_project_process.php?post_id=<?php echo $row['id']; ?>'">Delete</button>
                            </div>
                        </div>
                    </li>
                <?php
                }
                ?>
            </ul>
        </div>
    </div>

    <!-- Login Modal Box -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close" onclick="closeLogin()">&times;</span>
            <h2>Login</h2>
            <form action="login_process.php" method="post">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Username">
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password">
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <!-- Registration Modal Box -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <span class="close" onclick="closeRegister()">&times;</span>
            <h2>Registration</h2>
            <form action="register_process.php" method="post">
                <div>
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Name">
                </div>
                <div>
                    <label>Surname</label>
                    <input type="text" name="surname" placeholder="Surname">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Email">
                </div>
                <div>
                    <label>Contact</label>
                    <input type="text" name="contact" placeholder="Contact Number">
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password">
                </div>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal Box Layer -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <span class="close" onclick="closeEdit()">&times;</span>
            <h2>Edit Form</h2>
            <form action="editform_process.php" method="post">
                <input type="hidden" name="post_id" id="edit_post_id">
                <div>
                    <label>Project Name:</label>
                    <input type="text" name="project_name" id="edit_project_name" placeholder="Project Name" required>
                </div>
                <div>
                    <label>Project Link:</label>
                    <input type="text" name="project_link" id="edit_project_link" placeholder="Project Link">
                </div>
                <div>
                    <label>GitHub Link:</label>
                    <input type="text" name="github_link" id="edit_github_link" placeholder="GitHub Link">
                </div>
                <div>
                    <label>Description:</label>
                    <input type="text" name="description" id="edit_description" placeholder="Description">
                </div>
                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        function showModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.style.display = "flex";
            setTimeout(() => {
                modal.classList.add("active");
            }, 10);
        }

        function hideModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove("active");
            setTimeout(() => {
                modal.style.display = "none";
            }, 350);
        }

        function openLogin() { showModal("loginModal"); }
        function closeLogin() { hideModal("loginModal"); }

        function openRegister() { showModal("registerModal"); }
        function closeRegister() { hideModal("registerModal"); }

        function openEdit(id) {
            fetch(`get_project.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if(data.error) {
                        alert(data.error);
                        return;
                    }
                    document.getElementById('edit_post_id').value = data.id;
                    document.getElementById('edit_project_name').value = data.project_name;
                    document.getElementById('edit_project_link').value = data.project_link;
                    document.getElementById('edit_github_link').value = data.Github_link || data.github_link;
                    document.getElementById('edit_description').value = data.description;
                    
                    showModal("editModal");
                })
                .catch(err => console.error("Error loading project data:", err));
        }

        function closeEdit() { hideModal("editModal"); }

        window.onclick = function (event) {
            if (event.target.classList.contains('modal')) {
                hideModal(event.target.id);
            }
        }
    </script>
</body>
</html>