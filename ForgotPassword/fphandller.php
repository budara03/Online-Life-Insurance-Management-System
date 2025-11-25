<?php

require_once ("fpdbconn.php");


if(isset($_POST['btn'])) {
    $email=$_POST['email'];
    $oldpassword=$_POST['Opass'];
    $newpassword=$_POST['Npass'];
    $reenter=$_POST['Rpass'];

}

if($newpassword != $reenter)
{
    echo "<script>alert('New Password does not Match');</script>";
}
else {
    $ssql = "select `customer_ID` from `registered_customer` WHERE Email = '$email'";


    $result = mysqli_query($conn, $ssql);

    if ($result) {
        $q1="UPDATE `registered_customer` SET `C_Password`='$newpassword' WHERE Email = '$email'";
        $result4 =mysqli_query($conn,$q1);
    }

    header("Location: ../login/login.php");
}









?>