<?php
//Create the Connection
$con = new mysqli("localhost","root","","test");
$server = "localhost";
$un="root";
$pw="";
$db="ceylon_insurance";

$con = new mysqli ($server, $un ,$pw ,$db);

if($con -> connect_error)
{
    die(" Connection Failed" .$con -> connect_error);
}
else
{
    echo"Connected Successfully <br>";
}
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $policynumber = $_POST['number'];
    $relationship = $_POST['relationship'];

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $nic = $_POST['nic'];
    $address = $_POST['address'];
    $number = $_POST['no'];
    $email = $_POST['email'];
}

echo "Policyholder Details <br>";
echo "Policyholder first name: ".$firstname."<br>";
echo "Policyholder last name: ".$lastname."<br>";
echo "Policyholder's insurance policy number: ".$policynumber."<br>";
echo "Beneficiary between Policyholder relationship: ".$relationship."<br><br>";

echo "Beneficiary Details <br>";
echo "Beneficiary First name: ".$fname."<br>";
echo "Beneficiary Last name: ".$lname."<br>";
echo "Beneficiary NIC number: ".$nic."<br>";
echo "Beneficiary Contact number: ".$number."<br>";
echo "Beneficiary email: ".$email."<br>";


?>