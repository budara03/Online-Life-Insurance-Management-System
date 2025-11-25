<?php

require_once("../dbconnection.php");
//this should be carried on sessions
$userID = $_SESSION['user_id'];

$Number = $_POST['Number'];
$Nameincard= $_POST['Nameincard'];
$expdate= $_POST['expdate'];
$cvv = $_POST['cvv'];
$currentDate = date("Y-m-d");

//this should be carried on by sessions
$amount = 120;


$cvv = $_POST['cvv'];

// Validate payment
$sql = "SELECT * FROM pvalidation WHERE cnum = '$Number'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

$timestamp1 = strtotime($expdate);
$timestamp2 = strtotime($currentDate);




if (mysqli_num_rows($result) == 1) {
    // Validate expiry date and CVV
    if ($cvv == $data['cvv']) {
        if ($timestamp1 > $timestamp2) {
            echo "Card  Expiration Date validation is Valid";


            // Insert payment data into database
            $sql = "INSERT INTO `payment`(`customer_ID`, `payment_date`, `Amount`) VALUES ('$userID','$timestamp2','$amount')";
            if (mysqli_query($conn, $sql)) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }


        } else {
            echo "Card Expiration Date validation is invalid";
        }
        echo "CVV verification is valid ";
    } else {
        echo "CVV verification  and  CVV verification is failed ";
    }


}



?>