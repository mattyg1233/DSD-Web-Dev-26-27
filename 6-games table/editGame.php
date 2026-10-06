<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        require("./scripts/connect.php");
        $sentID = $_GET["ID"];
        $SQL="SELECT * FROM tblGames WHERE gamesID = $sentID";
        $result = mysqli_query($conn,$SQL);
        while($row = mysqli_fetch_assoc($result)){

    ?>

    <form action="" method="post">
        <label for="sGameName">Game Name</label>
        <input type="text" name="sGameName" id="sGameName" value='<?php echo($row['GameName']); ?>''>
        

        <label for="iPrice">price</label>
        <input type="real" name="iPrice" id="iPrice" value='<?php echo($row['Cost']); ?>'>
        

    </form>
    <?php 
        }
    ?>
</body>
</html>