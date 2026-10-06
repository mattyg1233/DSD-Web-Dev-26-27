<?php
    require("connect.php");
    $sentID =$_GET["ID"];
    $SQL="DELETE FROM tblgames WHERE gamesID = $sentID";
    mysqli_query($conn,$SQL);

    header("location:../index.php")
?>