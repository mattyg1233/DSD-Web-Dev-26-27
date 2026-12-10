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
        <a href="index.php">shippers</a>
        <a href="registerpage.php">register</a>
        <a href="login.php">login</a>
        <a href="allfiltereddetails.php" aria-current="page">filtered data</a>
    </nav>
   
    <table class="shippers-table">
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php
                require("scripts/connect.php");

                $sql = "SELECT * FROM shippers";
                $results = mysqli_query($conn, $sql);
                
                foreach($results as $result){
                    echo"<tr>";
                    foreach ($result as $item){
                        echo "<td> '$item' </td>";
                    }
                    echo"</tr>";
                }
            ?>
        </tbody>
    </table>

    <table>
        <tr>
            <th>id</th>
            <th>Product name</th>
            <th>suplier id</th>
            <th>catagory id</th>
            <th>quantity per unit</th>
            <th>unit price</th>
            <th>unit in stock</th>
            <th>units in stock</th>
            <th>units on order</th>
            <th>discontinued</th>
        </tr>
            <?php
                require("scripts/connect.php");

                $sql = "SELECT * FROM products WHERE ProductName LIKE 'p%'";
                $results = mysqli_query($conn, $sql);
                
                foreach($results as $result){
                    echo"<tr>";
                    foreach ($result as $item){
                        echo "<td> '$item' </td>";
                    }
                    echo"</tr>";
                }
            ?>

    <h1> display all products</h1>
    <table>
        <?php
            require("scripts/connect.php");

            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){

                echo("<tr><td>".$row["ProductName"]."<tr><td>");
            }

        ?>

    <h1>employees with peacock as last name</h1>
    <table>
        <?php
            require("scripts/connect.php");

            $sql = "SELECT * FROM employees WHERE LastName = 'Peacock'";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){

                echo("<tr><td>".$row["FirstName"].$row["LastName"]."<tr><td>");
            }

        ?>
    </table>

    <table>
        <?php
            require("scripts/connect.php");

            $sql = "SELECT * FROM customers WHERE ContactTitle = 'Owner'";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){

                echo("<tr><td>".$row["ContactName"]."<tr><td>");
            }

        ?>
    </table>

    <h1>product cost £21</h1>
    <table>
        <?php
            require("scripts/connect.php");

            $sql = "SELECT * FROM products WHERE UnitPrice = 21";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)){

                echo("<tr><td>".$row["ProductName"]."<tr><td>");
            }

        ?>
    </table>
</body>
</html>