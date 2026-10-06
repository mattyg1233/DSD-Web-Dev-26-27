<?php
    $severname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dbJuan";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if(!$conn) {
        die("error, dose not work");
    } else{
        echo("you connect");
    }
?>