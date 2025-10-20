<?php
require_once 'config.php';

$name = filter_input(INPUT_POST, "name");
$email = filter_input(INPUT_POST, "email");
$rating= filter_input(INPUT_POST, "rating");
$comment = filter_input(INPUT_POST, "comments");


if (isset($_POST["add"])) {
    $sql = "INSERT INTO review (name, email, rating, comment) VALUES ('$name','$email','$rating','$comment')";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "<script>alert(' Thank you for your feedback')</script>";
        require_once 'index.php';
    } else {
        echo "<script>alert('Not succes')</script>";
        require_once 'index.php';
    }
}

