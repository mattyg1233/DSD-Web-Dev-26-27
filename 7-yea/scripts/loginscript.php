<?php
    require("connect.php");

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM tblusers WHERE username = '$username'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)== 1){

        $row = mysqli_fetch_assoc($result);

        $sStorePassword = $row['password'];

        if (password_verify($password,$sStorePassword)){
            echo("user will be logged in");
        }
        else{
            echo("the user no login");
        }
    
    }
?>