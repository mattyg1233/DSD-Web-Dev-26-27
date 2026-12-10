<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylesheet/style.css">
</head>
<body>
    <nav>
        <a href="index.html">Home</a>
        <a href="rates.php" >Rates</a>
        <a href="fleet.html">Fleet</a>
        <a href="enquiry.html">Enquiry</a>
        <a href="booking.php">booking</a>
        <a href="register.php" aria-current="page">register</a>
        <a href="login.php">login</a>
    </nav>

    <h1>register</h1>
    <form action="scripts/registerscript.php" method="post">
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