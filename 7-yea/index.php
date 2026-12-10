<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php" aria-current="page">shippers</a>
        <a href="registerpage.php">register</a>
        <a href="login.php">login</a>
        <a href="allfiltereddetails.php">filtered data</a>
    </nav>

    <h1> display all shippers</h1>
    <table>
        <tr>
            <th>Company name</th>
        </tr>
        <?php
            require("scripts/connect.php");

            $sql = "SELECT * FROM shippers";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){

                echo("<tr><td>".$row["CompanyName"]."<tr><td>");
            }

        ?>
    </table>
</body>
</html>
