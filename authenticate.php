<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$valid_user = "admin";
$valid_pass = "1234";

if($username == $valid_user && $password == $valid_pass)
{
    $_SESSION['user'] = $username;

    // Cookie for remember me
    if(isset($_POST['remember']))
    {
        setcookie("user", $username, time()+3600); // 1 hour
    }

    header("Location: dashboard.php");
}
else
{
    echo "Invalid Username or Password";
}
?>