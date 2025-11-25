<?php
require_once('../dbconnection.php');
/*
 session_start();
 $user_id = $_SESSION['customer_ID'];
 */
$user_id =2;
$sql34 = "SELECT * FROM registered_customer WHERE customer_ID = $user_id";

$result34 =$conn->query($sql34);
$user=[];



if ($result34->num_rows > 0) {
    //output data of each row
    $user = $result34->fetch_assoc();
} else {
    echo "0 results";
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit profile</title>
    <link rel="stylesheet" href="../Header-Footer/naviandfooter.css">
    <link rel="stylesheet" href="Editprofile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>
<body>
<header>
    <div class ="navbar">
        <img src ="logo.jpg">
        <ul class ="link">
            <li> <a href="../Home/Home.php">Home</a></li>
            <li> <a href="../../Thakkif/Our Products/Our_Products.html">Our Product</a></li>
            <li> <a href="../FAQ/newFAQ.php">FAQ</a></li>
            <li> <a href="../../Thakkif/Benificiary Update Form/Benificiary_Update_Form.html">Beneficiary Update Form</a></li>
            <li> <a href="../../Aaqib/about.php">About us</a></li>
            <li> <a href="../../Thanis/claim.php">Claim Submission</a></li>
            <li> <a href="../Payment/payment.php">Pay Online</a></li>
        </ul>
        <a href=""><button class="bntlogin-popup">Login</button></a>
        <a href=""><button class="bntsignup-popup">Sign up</button></a>
    </div>
</header>
<div class="container1">
    <form action="edithandler.php" method="post">
        <div class ="prow">
            <div class ="column">


              <h3 class="title">Edit your Profile</h3>

                <div class="inputBox">
                    <label for="name">Username :</label>
                    <input type ="text" id="name" name= "name" value="<?php echo $user['User_Names'] ?>">
                </div>
               <div class="flex">
                <div class="inputBox">
                    <label for = "fist_name" >First Name : </label>
                    <input type ="text" id="fist_name" name="fist_name" value="<?php echo $user['F_name'] ?>" >
                </div>
                
                <div class="inputBox">
                <label for ="last_name"> Last Name : </label>
                <input type ="text" id ="last_name" name="last_name" value="<?php echo $user['L_name']?>" >
                </div>
                </div>
                <div class="inputBox">
                    <label for="email">Email :</label>
                    <input type="text" id="email" name="email" value="<?php echo $user['Email']?>" >
                </div>
                <div class="inputBox">
                    <label for="Address">Address :</label>
                    <input type="text" id="Address" name="Address" value="<?php echo $user['C_Address']?>" >
                </div>
                
                <div class="flex">


                <div class="inputBox">
                    <label for="gender">Gender :</label>
                    <input type="text" id="gender" name="gender" value="<?php echo $user['Gender']?>" >
                </div>
                <div class="inputBox">
                    <label for="birth">Date Of Birth :</label>
                    <input type="text" id="birth" name="birth" value="<?php echo $user['DOB']?>" >
                </div>

                </div>

                <button type="submit" value = "update" class="sbtn"> Save Changers </button>
            </div>

        </div>

</div>


</div>

</form>
</div>
<footer>
    <div class ="container">
        <div class="socialicons">
            <a href=""><i class="fa-brands fa fa-facebook"></i></a>
            <a href=""><i class="fa-brands fa-instagram"></i></a>
            <a href=""><i class="fa-brands fa-linkedin"></i></a>
        </div>
        <div class="footerNav">
            <ul>
                <li><a href="http://localhost/MLB_04.02_08_IWT/Aaqib/contact-us.php">Contact us</a></li>
                <li><a href="http://localhost/MLB_04.02_08_IWT/Aaqib/termsandcondition.html">Terms & Conditions</a></li>
                <li><a href="http://localhost/MLB_04.02_08_IWT/Thanis/privacy-policy.html">Privacy Policy</a></li>
            </ul>

        </div>

    </div>
    <div class="footerbottom">
        <p> Ceylon Insurance. Copyright © 2024. All Rights Reserved</p>
    </div>
</footer>


</body>
</html>