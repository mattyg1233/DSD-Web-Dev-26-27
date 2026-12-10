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
        <a href="register.php">register</a>
        <a href="login.php" aria-current="page">login</a>
    </nav>

    <h1>login</h1>
    <form action="scripts/loginscript.php" method="post">
        <input type="text" name="Username">
        <br>
        <input type="password" name="Password">
        <br>
        <button type="submit" value="Login"> submit </button>
    </form>
</body>
</html>