<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student view</title>
</head>
<body>
    <h1>student page</h1>
    <?php
        require("scripts/connect.php");

        $sql = "SELECT * FROM tbstudent";
        $result = mysqli_query($conn,$sql);

        while($row = mysqli_fetch_assoc($result)){
            echo($row["first name"]);
            echo(" ");
            echo($row["surname"]);
            echo(" ");
            echo($row["course"]);
            echo("<br/>");
        }

    ?>
</body>
</html>