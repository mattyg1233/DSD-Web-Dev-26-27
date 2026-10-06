<?php
    $sSentGame = $_GET["sGameName"];
    //echo("the game is".$sSentGame)

    $SQL = "INSERT INTO tbgames (gamename) VALEUS ('$sSentGame');";
    echo($SQL);
    mysqli_query($conn,$SQL);
?>