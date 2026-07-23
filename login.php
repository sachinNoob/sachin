<?php
require_once "db_conn.php";
require_once "login_process.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(11, 15, 25, 0.8);
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: #0b0f19;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
            animation: popup .35s ease;
        }

        @keyframes popup {

            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        h2 {
            text-align: center;
            color: #4f46e5;
            margin-bottom: 30px;
            font-size: 30px;
        }

        .input-group {
            margin-bottom: 22px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .input-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            transition: .3s;
        }

        .input-group input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 5px rgba(79, 70, 229, .15);
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #4f46e5;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        button:hover {
            background: #3730a3;
            transform: translateY(-2px);
        }

        button:active {
            transform: scale(.98);
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #777;
            font-size: 14px;
        }

        @media(max-width:500px) {

            .login-box {
                padding: 30px 25px;
            }

            h2 {
                font-size: 26px;
            }

        }

        .error {
            display: none;
            color: #dc2626;
            font-size: 14px;
            margin-top: 6px;
            font-weight: 500;
        }

        .error.show {
            display: block;
        }

        .input-error {
            border: 2px solid #dc2626 !important;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .12);
        }
    </style>

</head>

<body>

    <div class="login-box">

        <h2>Admin Login</h2>

        <form id="loginForm" method="post" action="login_process.php">

            <div class="input-group">
                <label>User ID</label>

                <input type="text" id="userid" name="userid" placeholder="Enter User ID">

                <p id="useridError" class="error"></p>
            </div>

            <div class="input-group">
                <label>Password</label>

                <input type="password" id="password" name="password" placeholder="Enter Password">

                <p id="passwordError" class="error"></p>
            </div>

            <button type="submit">Login</button>

        </form>

        <div class="footer">
            Admin Panel Access
        </div>

    </div>
    <script>

        const form = document.getElementById("loginForm");

        const userid = document.getElementById("userid");
        const password = document.getElementById("password");

        const useridError = document.getElementById("useridError");
        const passwordError = document.getElementById("passwordError");

        form.addEventListener("submit", function (e) {

            let valid = true;

            // Reset
            useridError.classList.remove("show");
            passwordError.classList.remove("show");

            userid.classList.remove("input-error");
            password.classList.remove("input-error");

            // User ID
            if (userid.value.trim() === "") {

                useridError.textContent = "Please enter your User ID.";
                useridError.classList.add("show");

                userid.classList.add("input-error");

                valid = false;
            }

            // Password
            if (password.value.trim() === "") {

                passwordError.textContent = "Please enter your Password.";
                passwordError.classList.add("show");

                password.classList.add("input-error");

                valid = false;
            }

            if (!valid) {
                e.preventDefault();
            }

        });
    </script>
</body>

</html>