<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.css">
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3-dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="vendor/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
    <script src="vendor/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">

    <style>
        body {
            margin: 25px;
            background-image: url('../..//images/bg.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-color: lightgray;

        }

        .btn {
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
                <a class="nav-link" href="update.php">Update </a>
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
                            <input type="text" class="form-control" id="inputEmail3" placeholder="Enter ID  Here"
                                name="id">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-10">
                            <button type="submit" name="search" class="btn btn-primary">Search</button>

                        </div>
                    </div>
                </fieldset>

                <?php
                 require_once 'config.php';
                    $database = mysqli_select_db($connection, 'photographyweb');
                    $id = "";

                    if (isset($_POST['search'])) {
                        $id = $_POST['id'];
                    }
                    $sql = "SELECT * FROM customer WHERE id='$id'";
                    $result = $connection->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {

                           
                        $id = $row['id'];
                        $name = $row['name'];
                        $phnumber = $row['phonenumber'];
                        $category = $row['category'];
                        $date = $row['date'];
                        $description = $row['description'];

                        echo "<forme>";
                        echo "<label>ID</label><input name='id_n' class='form-control' value='$id'>";
                        echo "<label>Name</label><input name='name_n' class='form-control' value='$name'>";
                        echo "<label>Phone Number</label><input name='ph_n' class='form-control' value='$phnumber'>";
                        echo "<label>Category</label><input name='cate-n' class='form-control' value='$category'>";
                        echo "<label>Date</label><input name='date_n' class='form-control' value='$date'>";
                        echo "<label>Description</label><input name='des_n' class='form-control' value='$description'>";

                            echo '<br>';
                            echo "<div class='form-group row'>
                    <div class='col-sm-10'>
                        <button type='submit' name='update' class='btn btn-primary'>Update</button>
                    </div>
                </div>";
                            echo "</forme>";
                        }
                    } else {
                        echo "0 result";
                    }
                    //  }$connection->close();
                    ?>

                    <?php
                    /*  require_once '../include/config.php';
                      $database = mysqli_select_db($connection, 'training_school_web'); */


                    $id = filter_input(INPUT_POST, "id_n");
                    $name = filter_input(INPUT_POST, "name_n");
                    $phnumber = filter_input(INPUT_POST, "ph_n");
                    $category = filter_input(INPUT_POST, "cate-n");
                    $date = filter_input(INPUT_POST, "date_n");
                    $description = filter_input(INPUT_POST, "des_n");
                  
                    $sql1 = "UPDATE customer SET id='$id' ,name='$name', Phonenumber='$phnumber', category='$category', description='$description' WHERE id ='$id'";

                    if (isset($_POST['update'])) {
                        if ($connection->query($sql1) === TRUE) {
                            echo "Record updated successfully.";
                        } else {
                            echo "Error updating record: " . $connection->error;
                        }
                    }



                    // $connection->close();
                    ?>

                <?php
                /*  require_once '../include/config.php';
                      $database = mysqli_select_db($connection, 'training_school_web'); */


                // $id = filter_input(INPUT_POST, "id_n");
                // $name = filter_input(INPUT_POST, "name_n");
                // $phnumber = filter_input(INPUT_POST, "ph_n");
                // $category = filter_input(INPUT_POST, "cate-n");
                // $date = filter_input(INPUT_POST, "date_n");
                // $description = filter_input(INPUT_POST, "des_n");


                // $sql1 = "UPDATE customer SET ID='$id' ,Name='$name', Phone Number='$phnumber', Category='$category', Description='$description' WHERE id ='$id'";

                // if (isset($_POST['update'])) {
                //     if ($connection->query($sql1) === TRUE) {
                //         echo "Record updated successfully.";
                //     } else {
                //         echo "Error updating record: " . $connection->error;
                //     }
                // }



                // $connection->close();
                ?>
                <?php
                if (isset($_POST['delete'])) {
                }
                ?>
                <?php
                if (isset($_POST['delete'])) {
                    $sql = "DELETE FROM customer WHERE id='$id'";

                    if (mysqli_query($connection, $sql)) {
                        echo "Record deleted successfully";
                    } else {
                        echo "Error deleting record: " . mysqli_error($connection);
                    }

                    mysqli_close($connection);
                }
                ?>

            </form>
        </div>
        <!-- <script src="../Vender/bootstrap-4.6.2-dist/bootstrap-4.6.2-dist/jquery.slim.min.js" type="text/javascript"></script>
            <script src="../Vender/bootstrap-4.6.2-dist/bootstrap-4.6.2-dist/js/bootstrap.min.js" type="text/javascript"></script> -->
</body>

</html>