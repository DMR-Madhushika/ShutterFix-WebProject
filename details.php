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
                background-image: url('image/bg2.jpg');
                background-repeat: no-repeat;
                background-size: cover;

            }


            h3 {
                font-family: times new roman;
                font-style: italic;
            }

            #box1 {
                border: 2px solid lightslategray;
                margin-left: 10px;
                padding: 20px;
                border-radius: 15px;
                align-items: center;
            }
        </style>
    </head>

<body>
    <div class="container-fluid">
        <form action="insert.php" method="POST" id="box1">
            <h2>Add Customer Details </h2>

            <div class="form-group ">
                <label for="id">Event ID :</label>
                <input type="text" id="id" name="id" class="form-control" placeholder="Enter Event ID">
            </div>
            <br>
            <div class="form-group ">
                <label for="name">Customer Name :</label>
                <input type="name" id="name" name="name" class="form-control" placeholder="Enter Customer Name">
            </div>
            <br>
            <div class="form-group ">
                <label for="phnumber">Phone Number :</label>
                <input type="phnumber" id="phnumber" name="phnumber" class="form-control" placeholder="Enter Phone Number">
            </div>
            <br>
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" class="form-control" name="category">
                    <option value="">Select Category</option>
                    <option value="wedding">Wedding</option>
                    <option value="event">Event</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>
            <br>
            <div class="form-group ">
                <label for="phnumber">Date :</label>
                <input type="date" id="date" name="date" class="form-control" placeholder="Select Date">
            </div>
            <br>
            <div class="form-group ">
                <label for="description">Description :</label>
                <input type="description" id="description" name="description" class="form-control" placeholder="Enter Description">
            </div>

            <br>
            <div class="form-group">
                <button type="submit" name="add" class="btn btn-primary">Submit</button>
                <a class="btn btn-primary mr-3" href="search.php" role="button">Search</a>
                <a class="btn btn-primary mr-3" href="update.php" role="button">Update </a>
                <a class="btn btn-primary" href="delete.php" role="button">Delete</a>
            </div>
            <br>

        </form>
    </div>
</body>
</html>