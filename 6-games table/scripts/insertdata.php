<?php
    require ("connect.php");
    $sGamename = $_POST["sgamename"];
    $sGenre = $_POST["sgenre"];
    $sRelaseYear = $_POST["srealeseyear"];
    $sCost = $_POST["scost"];
    $sAgeRateing = $_POST["sagerateing"];
    $splatform = $_POST["splatform"];
    
    

    $SQL = "INSERT INTO tblgames (GameName,PlatformID,GenreID,RealaseYear,Cost,AgeRateing) VALUES ('$sGamename','$splatform','$sGenre','$sRelaseYear','$sCost','$sAgeRateing');";
    echo($SQL);
    mysqli_query($conn,$SQL);
?>