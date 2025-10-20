<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Popup</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/navbar.css">

    <!-- <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.css">
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="vendor/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css"> -->

    <style>
        /* Dark overlay background */
        .overlay {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(246, 245, 244, 0.8);
            transition: opacity 500ms;
            opacity: 0;
            visibility: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            /* Higher than Bootstrap carousel */
        }

        /* Show overlay when targeted */
        .overlay:target {
            visibility: visible;
            opacity: 1;
        }

        /* Transparent login box */
        .wrapper {
            background: rgba(255, 255, 255, 0.2);
            /* Transparent background */
            backdrop-filter: blur(10px);
            /* Blur effect */
            padding: 30px;
            width: 460px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.3);
            text-align: left;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            position: relative;
            z-index: 1051;
            /* Above overlay */
        }

        /* Close button */
        .wrapper .close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            font-weight: bold;
            text-decoration: none;
            color: #333;
        }

        /* Form styling */
        .container {
            padding: 20px;
        }

        form label {
            text-transform: uppercase;
            font-weight: 500;
            letter-spacing: 2px;
            text-align: left;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        /* Login button */
        input[type="submit"] {
            background-color: #403e3d;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: transparent;
        }

        /* Forgot password & register options */
        .login-options {
            margin-top: 10px;
        }

        .login-options a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        .login-options a:hover {
            text-decoration: underline;
        }

        #box {
            border: 2px solid purple;
            margin-left: 10px;
            padding: 20px;
            border-radius: 15px;
            width: 340px;
        }

        /* .center {
            margin: auto;
            width: 60%; */
        /* border: 3px solid #73AD21;*/
        /* padding: 10px; */
        /* } */
    </style>
</head>

<body>

    <!-- Login Pop-up Page -->
    <div class="overlay" id="loginForm">
        <div class="wrapper">
            <h2>Login to Your Account</h2>
            <a href="#" class="close">&times;</a>
            <div class="content">
                <div class="container">
                    <form action="" method="post" name="f1" onsubmit="validate()" id="box">
                        <div>
                            <label>Username:</label>
                            <input type="name" class="form-control" name="name" id="uname" placeholder="Enter your username" onblur="unamevalidation()" required="">
                            <label name="unameError" id="unameError"></label>
                        </div>

                        <div>
                            <label>Password:</label>
                            <input type="pw" class="form-control" name="password" id="pw" placeholder="Enter your password" onblur="pwvalidation()" required="">
                            <label name="pwError" id="pwError"></label>
                        </div>

                        <!-- Forgot Password Link -->
                        <div class="login-options">
                            <a href="#">Forgot Password?</a>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button name="login" id="btn1" class="btn btn-dark mr-3" onclick="valid()" href="loginpage.php">Login</button>
                        </div>

                        <!-- Register Link -->
                        <div class="login-options">
                            <p>Don't have an account? <a href="loginpage.php">Register</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <!-- Login Pop-up Page -->
    <!-- <div class="overlay" id="loginForm">
        <div class="wrapper">
            <h2>Login to Your Account</h2>
            <a href="#" class="close">&times;</a>
            <div class="content">
                <div class="container">
                    <form action="" method="post" name="f1" onsubmit="validate()">
                        <label>Username:</label>
                        <input type="name" class="form-control" name="name" id="uname" placeholder="Enter your username" onblur="unamevalidation()" required="">
                        <label name="unameError" id="unameError"></label>

                        <label>Password:</label>
                        <input type="pw" class="form-control" name="password" id="pw" placeholder="Enter your password" onblur="pwvalidation()" required="">
                        <label name="pwError" id="pwError"></label> -->

    <!-- Forgot Password Link -->
    <!-- <div class="login-options">
                            <a href="#">Forgot Password?</a>
                        </div> -->

    <!-- Submit Button -->
    <!-- <input type="submit" name="add" id="btn1" value="Login"> -->

    <!-- Register Link -->
    <!-- <div class="login-options">
                            <p>Don't have an account? <a href="register.php">Register</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->





    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <!-- Logo on the left -->
            <a class="navbar-brand" href="#">
                <img src="image/logo.png" alt="Logo" width="20%" height="25%" />
            </a>

            <!-- Navbar toggler for mobile view -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu on the right -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Photography</a>
                        <ul class="dropdown-menu">
                            <a class="dropdown-item" href="photographycommercial.php">Commercial</a>
                            <a class="dropdown-item" href="photographywedding.php">Wedding</a>
                            <a class="dropdown-item" href="photographyevent.php">Event</a>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Cinematography</a>
                        <ul class="dropdown-menu">
                            <a class="dropdown-item" href="cinematographycommercial.php">Commercial</a>
                            <a class="dropdown-item" href="cinematographywedding.php">Wedding</a>
                            <a class="dropdown-item" href="cinematographyeventpage.php">Event</a>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Post Production</a>
                        <ul class="dropdown-menu">
                            <a class="dropdown-item" href="photoeditingservices.php">Photo Editing</a>
                            <a class="dropdown-item" href="videoeditingservices.php">Video Editing</a>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reviewpage.php">Review</a>
                    </li>

                    <!-- <li class="nav-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                        </svg>
                    </li> -->
                    <li class="nav-item"> <a class="nav-link" href="loginpage.php">Admin </a></li>
                    <!-- href="#loginForm" Login -->

                </ul>
            </div>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="/vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="include/valid.js"></script>
</body>

</html>