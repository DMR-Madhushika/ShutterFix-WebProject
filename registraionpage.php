<!DOCTYPE html>
<html>

<head>

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.css">
        <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <script src="vendor/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">


        <style>
            body {
                margin: 25px;
                /* background-image: url('image/al.jpg'); */
                background-repeat: no-repeat;
                background-size: cover;

            }


            h3 {
                font-family: times new roman;
                font-style: italic;
            }

            #box1 {
                border: 2px solid purple;
                margin-left: 10px;
                padding: 20px;
                border-radius: 15px;
                width: 600px;
            }
        </style>
    </head>

<body>
    <div class="container-fluid">
        <form action="register_process.php" method="POST" id="box1">
            <h2>Registration</h2>

            <div class="form-group was-validated">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="form-group was-validated">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="form-group was-validated">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <br>
            <div class="form-group">
                <button type="submit" name="add"   class="btn btn-primary">Register</button>
            </div>
            <br>
            <div class="form-group">
                <p>Already have an account? <a href="#loginForm">Login here</a></p>
            </div>

        </form>
    </div>
</body>

</html>