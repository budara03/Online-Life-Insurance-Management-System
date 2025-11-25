<?php

require("conn/config.php");

$mail = $_POST['email'];
$password = $_POST['password'];



$sql = "SELECT * FROM `registered_customer` WHERE C_Password = '$password'";
$result = mysqli_query($conn,$sql);
$numrows = mysqli_num_rows($result);
$row = mysqli_fetch_assoc($result);

if($numrows > 0){
    if($row['C_Password']== $password){
        echo "Password is correct" ;
    }
    else{
        echo "Error password is connect";
    }
}
else{
    echo "Username is not registered";
}



?>