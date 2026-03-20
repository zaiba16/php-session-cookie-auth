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
<title>Second Page</title>
</head>

<body>

<h2>This is Page 2</h2>

<p>Logged in as: <?php echo $_SESSION['user']; ?></p>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>