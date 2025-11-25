<?php
// Requesting database connection
require_once('../dbconnection.php');
 /*this should be  a $_SESSION
$userid = $_SESSION['user_id'];*/
$userid = 2;
$username = $_POST['name'];
$first_name = $_POST['fist_name'];
$last_name = $_POST['last_name'];
$DOB = $_POST['birth'];
$Address = $_POST['Address'];
$email = $_POST['email'];
$gender =$_POST['gender'];



// SQL query to update user information in the database

    /*$sql = "UPDATE registered_customer SET User_Names ='$username',F_name='$first_name',L_name='$last_name', DOB='$DOB',C_Address ='$Address', Email='$Email',Gender='$Gender' WHERE `customer_ID`=' $userid '";*/
      $sql2=  "UPDATE registered_customer SET User_Names ='$username',F_name='$first_name',L_name='$last_name',DOB='$DOB',C_Address='$Address',email='$email',gender='$gender' WHERE `customer_ID`=' $userid ' ";
    // Execute the SQL query
    if ($conn->query($sql2) === TRUE) {
        echo "Record updated successfully";
        header('Location:Editprofile.php');
           }
    else {
        echo "Error updating record: " . $conn->error;
    }



/*
session_start();

 $userid = $_SESSION['customer_id'];

 $userid = 1;
$username = $_POST['name'];
$first_name = $_POST['fist_name'];
$last_name = $_POST['last_name'];
$DOB = $_POST['birth'];
$Address = $_POST['Address'];
$Email = $_POST['Email'];
$Gender =$_POST['Gender'];




*/

?>