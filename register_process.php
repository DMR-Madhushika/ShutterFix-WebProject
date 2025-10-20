<?php
// include 'config.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $name = $_POST['name'];
//     $email = $_POST['email'];
//     $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

//     $query = "INSERT INTO admin (name, email, password) VALUES ('$name', '$email', '$password')";
//     $stmt = $db->prepare($query);
//     $stmt->bind_param("sss", $name, $email, $password);
//     $stmt->execute();

//     if ($stmt->affected_rows > 0) {
//         echo "Registration successful! Please <a href='login.php'>login</a>.";
//     } else {
//         echo "Registration failed. Please try again.";
//     }

//     $stmt->close();
// }

// $db->close();
// ?

require_once 'config.php';

$name = filter_input(INPUT_POST, "name");
$email = filter_input(INPUT_POST, "email");
$password= filter_input(INPUT_POST, "password");


if (isset($_POST["add"])) {
    $sql = "INSERT INTO admin (name, email, password) VALUES ('$name','$email','$password')";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "<script>alert(' Registration successfully!')</script>";
        require_once 'index.php';
    } else {
        echo "<script>alert('Registration failed. Please try again.')</script>";
        require_once 'index.php';
    }
}


?>