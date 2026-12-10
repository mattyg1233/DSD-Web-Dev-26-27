<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <a href="index.php">shippers</a>
        <a href="registerpage.php">register</a>
        <a href="login.php" aria-current="page">login</a>
        <a href="allfiltereddetails.php">filtered data</a>
    </nav>

    <h1>login</h1>
    <form action="scripts/loginscript.php" method="post">
        <label for="spassword">Username:</label>
        <input type="text" name="username" id="username" required>
        <br>
        <label for="spassword">Password:</label>
        <input type="password" name="password" id="password" required>
        <br>
        <button type="submit" value="Login"> submit </button>
    </form>
</body>
</html>