<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>

<h2>User Login</h2>

<form method="post" action="authenticate.php">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    
    <input type="checkbox" name="remember"> Remember Me<br><br>

    <input type="submit" value="Login">
</form>

</body>
</html>