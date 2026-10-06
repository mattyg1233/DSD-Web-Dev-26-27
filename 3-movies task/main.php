<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <table>
        
        <tr>
            <th>name</th>
            <th>genre</th>
        </tr>
        <?php 
            require("scripts/connect.php");

            $sql = "SELECT * FROM tbmovie";
            $result = mysqli_query($conn,$sql);

            while($row = mysqli_fetch_assoc($result)){
                echo"<tr>";
                echo("<td>" . $row['movieName']."</td>");
                echo("<td>" .$row['genre']."</td>");
                echo"</tr>";
            }
    
        ?>
    </table>
</body>
</html>