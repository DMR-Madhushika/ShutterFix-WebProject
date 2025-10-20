<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="valid.js"></script>

    <style>
        body {
            margin: 25px;
            background-image: url('image/bg1.jpeg');
            background-repeat: no-repeat;
            background-size: cover;
        }
        h3 {
            font-family: 'Times New Roman', serif;
            font-style: italic;
        }
        #box {
            border: 2px solid purple;
            margin-left: 10px;
            padding: 20px;
            border-radius: 15px;
            width: 600px;
        }
        .center {
            margin: auto;
            width: 60%;
            padding: 10px;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="center">
            <h3 class="center">ADMIN PANEL</h3>
            <form action="login.php" method="post" name="f1" onsubmit="return validate()" id="box">
                <div class="form-outline form-white mb-4">
                    <label for="uname" style="font-weight: bold;">User Name:</label>
                    <input type="text" class="form-control" name="name" id="uname" placeholder="Enter your username" onblur="unamevalidation()" required>
                    <label id="unameError" class="text-danger"></label>
                </div>

                <div class="form-outline form-white mb-4">
                    <label for="pw" style="font-weight: bold;">Password:</label>
                    <input type="password" class="form-control" name="password" id="pw" placeholder="Enter your password" onblur="pwvalidation()" required>
                    <label id="pwError" class="text-danger"></label>
                </div>

                <button type="submit" name="add" id="btn1" class="btn btn-dark">Login</button>
            </form>
        </div>
    </div>

</body>
</html>
