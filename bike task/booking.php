<?php
    $errors = [];
    $name = "";
    $email = "";
    $days = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = trim($_POST["customerName"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $days = trim($_POST["days"] ?? "");

        if (empty($name)) {
            $errors[] = "Customer name is required.";
        }

        if (empty($email)) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if ($days === "") {
            $errors[] = "Number of days is required.";
        } elseif (filter_var($days, FILTER_VALIDATE_INT) === false || (int)$days < 1) {
            $errors[] = "Days must be a whole number of at least 1.";
        }
    }
?>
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
        <a href="rates.php" aria-current="page">Rates</a>
        <a href="fleet.html">Fleet</a>
        <a href="enquiry.html">Enquiry</a>
        <a href="booking.php">booking</a>
        <a href="register.php">register</a>
        <a href="login.php">login</a>
    </nav>


    <?php if (!empty($errors)): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <p style="color: green;">Booking submitted successfully!</p>
    <?php endif; ?>


    <form action="" method="POST" novalidate>
        <input type="text" name="customerName" placeholder="Customer Name">
        <input type="email" name="email" placeholder="Email">
        <input type="number" name="days" placeholder="Days">
        <button type="submit">Submit</button>
    </form>
</body>
</html>
