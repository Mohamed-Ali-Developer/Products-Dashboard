<?php

require_once("connection.php");
require_once("Validation.php");

session_start() ;


$userName =$_POST["username"];
$email =$_POST["email"];
$phoneNum =$_POST["phone"];
$password =$_POST["password"];
$remember =$_POST["remember"];



$usernameError = validateUsername($userName);
$emailError = validateEmail($email);
$phoneError = validatePhone($phoneNum);
$passwordError = validatePassword($password);

if ($usernameError !== null) {
    showError($usernameError);
}

if ($emailError !== null) {
    showError($emailError);
}

if ($phoneError !== null) {
    showError($phoneError);
}

if ($passwordError !== null) {
    showError($passwordError);
}





$sql = "SELECT * FROM adminuser
        WHERE username = '$userName'
        AND email = '$email'
        AND password = '$password'";

$result=mysqli_query($conn , $sql);


if (mysqli_num_rows($result) > 0) {
    $_SESSION["username"] = $userName ;
    $_SESSION["email"] = $email ;
    $_SESSION["password"] = $password  ;
    $_SESSION["phoneNum"] = $phoneNum ;
    header("Location: dashboard.php");
    exit;
} else {
    echo '<script>
            alert("You Cant login");
          </script>';
}

