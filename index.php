<?php
require_once "db_conn.php";

require_once "projectinfo.php";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #0f172a;
            color: white;
            scroll-behavior: smooth;
        }

        header {
            position: fixed;
            width: 100%;
            top: 0;
            background: rgba(15, 23, 42, .9);
            backdrop-filter: blur(10px);
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #38bdf8;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            transition: .3s;
        }

        nav a:hover {
            color: #38bdf8;
        }

        /* Login Button */
        .login-btn {
            padding: 10px 22px;
            border: 2px solid #38bdf8;
            border-radius: 8px;
            color: #38bdf8;
            font-weight: 600;
        }

        .login-btn:hover {
            background: #38bdf8;
            color: white;
        }

        section {
            min-height: 100vh;
            padding: 120px 10%;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 55px;
        }

        .hero h1 span {
            color: #38bdf8;
        }

        .hero p {
            margin: 20px 0;
            color: #cbd5e1;
            line-height: 1.8;
        }

        .btns {
            display: inline-block;
            padding: 14px 30px;
            background: #38bdf8;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: .3s;
        }

        .btns:hover {
            background: #0ea5e9;
            transform: translateY(-3px);
        }

        .hero img {
            width: 350px;
            border-radius: 50%;
            border: 6px solid #38bdf8;
        }

        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
        }

        .about {
            text-align: center;
            color: #cbd5e1;
            line-height: 1.8;
        }

        .skills {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .skill {
            background: #1e293b;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            transition: .3s;
        }

        .skill:hover {
            transform: translateY(-8px);
            background: #38bdf8;
        }

        .projects {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .lists {
            width: 100%;
            max-width: 900px;
        }

        ul {
            padding: 0;
            margin: 0;
        }

        .listsproject {
            list-style: none;
            margin-bottom: 30px;
        }

        .projectlist {
            background: #1e293b;
            border: 1px solid rgba(56, 189, 248, .2);
            border-radius: 18px;
            padding: 28px;
            transition: .35s;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .25);
            overflow: hidden;
            position: relative;
        }

        .projectlist::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 6px;
            height: 100%;
            background: #38bdf8;
        }

        .projectlist:hover {
            transform: translateY(-8px);
            border-color: #38bdf8;
            box-shadow: 0 15px 40px rgba(56, 189, 248, .25);
        }

        .projectdtl {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            flex-wrap: wrap;
        }

        .projectdtl p:first-child {
            min-width: 130px;
            font-weight: 700;
            color: #38bdf8;
            font-size: 15px;
        }

        .projectdtl p:last-child {
            color: #e2e8f0;
            font-size: 15px;
            word-break: break-word;
            line-height: 1.7;
        }

        .projectdtl+br {
            display: none;
        }

        .projectdtl:not(:last-child) {
            margin-bottom: 18px;
        }

        

        .contact {
            text-align: center;
        }


        .contact input,
        .contact textarea {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 10px;
        }

        footer {
            text-align: center;
            padding: 30px;
            background: #020617;
        }

        @media(max-width:768px) {

            .hero {
                text-align: center;
                justify-content: center;
            }

            .hero img {
                margin-top: 40px;
                width: 250px;
            }

            .hero h1 {
                font-size: 40px;
            }

        }
    </style>

</head>

<body>

    <header>

        <div class="logo">Sachin Portfolio</div>

        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <a href="login.html" class="login-btn">Login</a>
        </nav>
    </header>

    <section id="home" class="hero">

        <div class="hero-text">
            <h1>Hello, I'm <span>Sachin Manandhar</span></h1>

            <h3>Developer</h3>

            <p>
                I build modern, responsive websites with beautiful user interfaces and great user experiences.
            </p>

            <a href="#projects" class="btns">View Projects</a>

        </div>

        <img src="bg.jpg" alt="Profile">

    </section>

    <section id="about">

        <h2>About Me</h2>

        <div class="about">
            <p>
                Hi, I'm <b>Sachin Manandhar</b>, a passionate web developer who enjoys building modern, responsive, and
                user-friendly websites. I love transforming ideas into functional web experiences through clean,
                efficient code.
            </p>
            <p>
                My core skills include <b>HTML, CSS, JavaScript, and PHP</b>, and I'm always exploring new technologies
                to
                improve my knowledge and development skills. I enjoy solving problems, creating intuitive user
                interfaces, and continuously learning to become a better developer.
            </p>
            <p>
                My long-term goal is to develop useful websites and applications that make everyday life easier for
                people around the world. I believe technology should be simple, accessible, and beneficial to everyone,
                and I want to create digital solutions that have a positive impact.
            </p>
            <p>
                I'm always excited to learn, take on new challenges, and build projects that help me grow as a
                developer.

            </p>
        </div>

    </section>

    <section id="skills">

        <h2>Skills</h2>

        <div class="skills">

            <div class="skill">
                <h3>HTML</h3>
            </div>

            <div class="skill">
                <h3>CSS</h3>
            </div>

            <div class="skill">
                <h3>JavaScript</h3>
            </div>

            <div class="skill">
                <h3>PHP</h3>
            </div>

        </div>

    </section>

    <section id="projects">

        <h2>Projects</h2>

        <div class="projects">

            <div class="lists">
                <ul type="none">
                    <?php

                    $result = fetchproject();
                    while ($row = $result->fetch_assoc()) {
                        ?>

                        <li class="listsproject">
                            <div class="projectlist">
                                <div class="projectdtl">
                                    <p>Project Name:</p>
                                    <p>
                                        <?php
                                        echo $row["project_name"];
                                        ?>
                                    </p>
                                </div>
                                <br>
                                <div class="projectdtl">
                                    <p>Project Link:</p>
                                    <p>
                                        <?php
                                        echo $row["project_link"];
                                        ?>
                                    </p>
                                </div>
                                <br>
                                <div class="projectdtl">
                                    <p>Github Link:</p>
                                    <p>
                                        <?php
                                        echo $row["Github_link"];
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </li>
                        <br>


                        <?php
                    }

                    ?>

                </ul>

            </div>
        </div>
    </section>

    <section id="contact">

        <h2>Contact Me</h2>

        <div class="contact">

            <input type="text" placeholder="Your Name">

            <input type="email" placeholder="Your Email">

            <textarea rows="6" placeholder="Your Message"></textarea>

            <a href="#" class="btn">Send Message</a>

        </div>

    </section>

    <footer>

        <p>© 2026 Sachin Manandhar | All Rights Reserved</p>

    </footer>

</body>

</html>