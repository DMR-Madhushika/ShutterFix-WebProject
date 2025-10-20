<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<html>

<head>
    <meta charset="UTF-8">
    <title></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <style>
        /*Review page style*/
        /* styles.css */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;

        }

        .container {
            /*width: 2080px;*/
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            /*font-family: cambiria;*/
        }

        .feedback-form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 15px;
            font-weight: bold;
            color: #555;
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

        ntextarea {
            resize: none;
        }

        button {
            background-color: #5cb85c;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #4cae4c;
        }
    </style>

</head>

<body>
    <!-- Navbar -->
    <!-- <div id="navbar"></div> -->
    <?php include('../include/navbar.php'); ?>

    <div class="container">
        <h1>Submit Your Feedback</h1>
        <form action="process_feedback.php" method="POST" class="feedback-form">
            <label for="name">Your Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Your Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="rating">Rating:</label>
            <select id="rating" name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">Excellent</option>
                <option value="4">Very Good</option>
                <option value="3">Good</option>
                <option value="2">Fair</option>
                <option value="1">Poor</option>
            </select>

            <label for="comments">Your Comments:</label>
            <textarea id="comments" name="comments" placeholder="Write your feedback here..." rows="5" required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>


    <?php
    // process_feedback.php
    //            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //                $name = htmlspecialchars($_POST['name']);
    //                $email = htmlspecialchars($_POST['email']);
    //                $rating = htmlspecialchars($_POST['rating']);
    //                $comments = htmlspecialchars($_POST['comments']);
    //
    //                // Example of writing data to a file
    //                $feedbackData = "Name: $name\nEmail: $email\nRating: $rating\nComments: $comments\n\n";
    //                file_put_contents('feedback.txt', $feedbackData, FILE_APPEND);
    //
    //                echo "<h1>Thank you for your feedback, $name!</h1>";
    //                echo "<a href='review.html'>Go back to the review page</a>";
    //            } else {
    //                header('Location: review.html');
    //                exit();
    //            }
    ?>

    <!-- Footer -->
    <div id="footer"></div>

    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Include Navbar and Footer
        fetch("../include/navbar.php")
            .then(response => response.text())
            .then(data => {
                console.log("Navbar Loaded:", data);
                document.getElementById("navbar").innerHTML = data;
            })
            .catch(error => console.error("Error loading navbar:", error));

        // .then(response => response.text())
        //     .then(data => document.getElementById("navbar").innerHTML = data);

        fetch("../include/footer.php")
            .then(response => response.text())
            .then(data => document.getElementById("footer").innerHTML = data);
    </script>

    </div>
</body>

</html>