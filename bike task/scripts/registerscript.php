<?php
    require("connect.php");

    $username = $_POST['username'];
    $password = $_POST['password'];

    $hash_pass = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO tbllogin(username,password) VALUES('$username', '$hash_pass')";
    if(mysqli_query($conn,$sql)){
        echo("acount has been created");
    } else{
        echo("error" .mysqli_error($conn));
    }

    mysqli_close($conn);

    header("location: ../registerPage.php");

?>