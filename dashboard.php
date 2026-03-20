<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>

<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<?php
if(isset($_COOKIE['user']))
{
    echo "Cookie Stored User: " . $_COOKIE['user'];
}
?>

<br><br>

<a href="page2.php">Go to Another Page</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>