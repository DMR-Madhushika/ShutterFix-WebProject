<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Review Page</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Background Image */
        body {
            background-image: url('./image/rev2.jpg'); /* Adjust path if needed */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Transparent Form Container */
        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.2); /* White with 20% opacity */
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(12px); /* Blurred glass effect */
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h1 {
            text-align: center;
            color: #fff;
        }

        .feedback-form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            font-weight: bold;
            color: #fff;
        }

        input,
        select,
        textarea,
        button {
            margin-top: 8px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        textarea {
            resize: none;
        }

        button {
            background-color:rgb(63, 54, 37);
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #4cae4c;
        }

        /* Footer Styling (Opaque) */
        .footer {
            background-color: #222;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
            position: relative;
            width: 100%;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div id="navbar"></div>

    <div class="container">
        <h1>Submit Your Feedback</h1>
        <form action="action.php" method="POST" class="feedback-form">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="rating">Rating:</label>
            <select id="rating" name="rating" required>
                <option value="">Select Rating</option>
                <option value="Excellent">Excellent</option>
                <option value="Very Good">Very Good</option>
                <option value="Good">Good</option>
                <option value="Fair">Fair</option>
                <option value="Poor">Poor</option>
            </select>

            <label for="comments">Your Comments:</label>
            <textarea id="comments" name="comments" placeholder="Write your feedback here..." rows="5" required></textarea>

            <button type="submit" name="add">Submit</button>
        </form>
    </div>

    <!-- Footer (Opaque) -->
    <!-- <div class="footer">
        <p>&copy; 2025 Your Website. All Rights Reserved.</p>
    </div> -->
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Include Navbar and Footer
        fetch("include/navbar.php")
            .then(response => response.text())
            .then(data => {
                console.log("Navbar Loaded:", data);
                document.getElementById("navbar").innerHTML = data;
            })
            .catch(error => console.error("Error loading navbar:", error));

        // .then(response => response.text())
        //     .then(data => document.getElementById("navbar").innerHTML = data);
</script>
</body>

</html>


















<div class="overlay" id="loginForm">
    <div class="wrapper">
        <h2>Login to Your Account</h2>
        <a href="#" class="close">&times;</a>
        <div class="content">
            <div class="container">
                <form action="" method="post" name="f1" onsubmit="return validate();">
                    <label>Username:</label>
                    <input type="text"  name="name" id="uname" placeholder="Enter your username" onblur="unamevalidation()" required>
                    <label id="unameError"></label> 

                    <label>Password:</label>
                    <input type="password"  name="password" id="pw" placeholder="Enter your password" onblur="pwvalidation()" required>
                    <label id="pwError"></label> 

                    <!-- Forgot Password Link -->
                    <div class="login-options">
                        <a href="#">Forgot Password?</a>
                    </div>

                    <!-- Submit Button -->
                    <input type="submit" name="add" id="btn1" value="Login">

                    <!-- Register Link -->
                    <div class="login-options">
                        <p>Don't have an account? <a href="register.php">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>