<?php
require_once 'config.php';

$id = filter_input(INPUT_POST, "id");
$name = filter_input(INPUT_POST, "name");
$phnumber = filter_input(INPUT_POST, "phnumber");
$category= filter_input(INPUT_POST, "category");
$date = filter_input(INPUT_POST, "date");
$description = filter_input(INPUT_POST, "description");


if (isset($_POST["add"])) {
    $sql = "INSERT INTO customer (id,name, phonenumber, category, date,description) VALUES ('$id','$name','$phnumber','$category','$date','$description')";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "<script>alert('Submitted Successfully.')</script>";
        require_once 'index.php';
    } else {
        echo "<script>alert('Submitted Failed.')</script>";
        require_once 'index.php';
    }
}

