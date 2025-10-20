<!DOCTYPE html>
<html lang="en">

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
            body{
                margin: 25px;
                background-image: url('image/bg.jpg');
                background-color: lightgray;
                background-repeat: no-repeat;
                background-size: cover;
            }
            .btn{
                color: white;
                background-color: blue;
            }
        </style>

    </head>

    <body>
          <nav class="navbar navbar-expand-lg navbar-light bg-light">

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" href="index.php">Home <span class="sr-only">(current)</span></a>
                    <a class="nav-link" href="details.php">Insert</a>
                    <a class="nav-link" href="update.php">Update  </a>
                    <a class="nav-link" href="search.php">Search</a>
                    <a class="nav-link" href="delete.php">Delete</a>
                </div>
            </div>
        </nav>
        <br>
        <div class="container">

            <div class="container">
                <form action="#" method="post">
                    <fieldset>
                        <div class="form-group row">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Enter ID</label>
                            <br>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="inputEmail3" placeholder="Enter ID"
                                       name="id">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-10">
                                <button type="submit" name="search" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                        <br>
                        <?php
                        echo "<table class='table table-bordered table-dark'>";
                        require_once 'config.php';
                        $database = mysqli_select_db($connection, 'photographyweb');

                        $id = "";
                        $name = "";
                        $phnumber = "";
                        $category = "";
                        $date = "";
                        $description = "";
                       

                        if (isset($_POST['search'])) {

                            $id = $_POST['id'];
                        }

                        $query = "SELECT * FROM customer WHERE id='$id'";
                        $query_run = mysqli_query($connection, $query);

                        while ($row = mysqli_fetch_array($query_run)) {

                            $id = $row['id'];
                            $name = $row['name'];
                            $phnumber = $row['phonenumber'];
                            $category = $row['category'];
                            $date = $row['date'];
                            $description = $row['description'];
                        }
                        if (is_null($id)) {

                            echo "<script>alert('enter valid data')</script>";
                        } else {
                            echo "<tr><th> ID </th><td>" . $id . "</td></tr>";
                            echo "<tr><th> Name </th><td>" . $name . "</td></tr>";
                            echo "<tr><th> Phone Number </th><td>" . $phnumber . "</td></tr>";
                            echo "<tr><th> Category </th><td>" . $category . "</td></tr>";
                            echo "<tr><th> Date </th><td>" . $date . "</td></tr>";
                            echo "<tr><th> Description </th><td>" . $description . "</td></tr>";
                           
                        }
                        echo "</table>";
                        ?>


                    </fieldset>
                </form>
            </div>
            <!-- <script src="../Vender/bootstrap-4.6.2-dist/bootstrap-4.6.2-dist/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../Vender/bootstrap-4.6.2-dist/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script> -->
  </body>
        </html>