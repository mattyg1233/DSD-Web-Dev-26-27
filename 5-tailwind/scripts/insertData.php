<?php
    require ("conect.php");
    $sName = $_POST["susername"];
    $sPassword = $_POST["spassword"];
    
    $hashed_password = password_hash($sPassword, PASSWORD_DEFAULT);

    $SQL = "INSERT INTO tbllogin (Username,Password) VALUES ('$sName','$hashed_password');";
    echo($SQL);
    mysqli_query($conn,$SQL);
?>