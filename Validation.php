<?php

function validateUsername($username)
{
    if (empty($username)) {
        return "Username is required";
    }

    if (strlen($username) < 3) {
        return "Username must be at least 3 characters";
    }

    return null;
}


function validateEmail($email)
{
    if (empty($email)) {
        return "Email is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }

    return null;
}


function validatePhone($phone)
{
    if (empty($phone)) {
        return "Phone is required";
    }

    if (!preg_match("/^[0-9]{11}$/", $phone)) {
        return "Phone must contain 11 digits";
    }

    return null;
}


function validatePassword($password)
{
    if (empty($password)) {
        return "Password is required";
    }

    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }

    return null;
}

function showError($message)
{
    echo '<script>
            alert("' . $message . '");
            window.location.href = "loginform.php";
          </script>';

    exit;
}
