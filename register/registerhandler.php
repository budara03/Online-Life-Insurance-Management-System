<?php
require_once("dbconnection.php");

$_SESSION['user_id'];
$_SESSION['uname'];


$email = $_POST['email'];
$password = $_POST['password'];
$uname = $_POST['uname'];


// SQL query to check if the email already exists
$sql_check_email = "SELECT * FROM `registered_customer` WHERE Email = '$email'";
$result_check_email = mysqli_query($conn, $sql_check_email);

// Check if the email already exists
if(mysqli_num_rows($result_check_email) > 0) {
    echo "User account already exists";
} else {
    // SQL query to insert a new user
    $sql_insert_user = "INSERT INTO `registered_customer`(`Email`, `C_Password` , `User_Names`) VALUES ('$email', '$password' , '$uname')";

    // Execute the insert query
    if(mysqli_query($conn, $sql_insert_user)) {
        echo "User account created successfully";
    } else {
        echo "Error: User account creation failed";
    }
}

// Close database connection
mysqli_close($conn);
?>

