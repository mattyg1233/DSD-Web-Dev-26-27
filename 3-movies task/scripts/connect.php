<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dbmovie";
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if(!$conn){
        die("error");
    }
?>