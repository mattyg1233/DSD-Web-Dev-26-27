<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <meta name="description" content="the greatest page to exsist">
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
    <main>
        <h1>rates</h1>
        <p>rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates rates </p>
        
        <table>
            <tr>
                <th>time</th>
                <th>half day</th>
                <th>full day</th>
            </tr>
            <tr>
                <td>price</td>
                <td>£5</td>
                <td>£10.01</td>
            </tr>

        </table>
        <img src="images/4et7w9cm.gif" alt="" height="250">

        <?php

            function hireCost(string $bikeType, int $days, float $accessories): float {

                $rates = [
                    'mountain' => 25,
                    'road'     => 30,
                    'electric' => 45
                ];

                
                $dailyRate = $rates[$bikeType] ?? 0;

                return ($dailyRate * $days) + $accessories;
            }

            $bikeType = 'mountain';
            $days = 3;
            $accessories = 10;

            $cost = hireCost($bikeType, $days, $accessories);

            echo "The cost of hiring a $bikeType bike for $days days with accessories is £$cost.";
        
        ?>
    </main>

        <footer>
            ⓒ dont steal my stuff   some contact detail
        </footer>
    
</body>
</html>