
<?php
    require("connect.php");

    $username = $_POST['Username'];
    $password = $_POST['Password'];

    $sql = "SELECT * FROM tbllogin WHERE Username = '$username'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)== 1){

        $row = mysqli_fetch_assoc($result);

        $sStorePassword = $row['Password'];

        if (password_verify($password,$sStorePassword)){
            echo("user will be logged in");
        }
        else{
            echo("the user no login");
        }
    
    }
?>