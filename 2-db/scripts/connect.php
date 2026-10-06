<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dbstudents";
    
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if(!$conn){
        die("error");
    }

?>