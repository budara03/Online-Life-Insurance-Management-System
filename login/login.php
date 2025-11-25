<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login_page</title>
  <link rel="stylesheet" href="login.css">





</head>

<body>

  <header>
    <div class="navbar">
      <img src ="logo.jpg">
      <ul class="link">
        <li> <a href="../../IT23222786/Home/Home.php">Home</a></li>
        <li> <a href="../../Thakkif/Our Products/Our_Products.html">Our Product</a></li>
        <li> <a href="../../IT23222786/FAQ/newFAQ.php">FAQ</a></li>
        <li> <a href="../../Thakkif/Benificiary Update Form/Benificiary_Update_Form.html">Beneficiary Update From</a></li>
        <li> <a href="../../Aaqib/about.php">About us</a></li>
        <li> <a href="../../Thanis/claim.php">Claim Submission</a></li>
        <li> <a href="../../IT23222786/Payment/payment.php">Pay Online</a></li>
      </ul>
      <a href="login.php"><button class="bntlogin-popup">Login</button></a>
      <a href="../register/inshurance(signup).php"><button class="bntsignup-popup">Sign up</button></a>
    </div>
  </header>




  <div class="fbody">
<form action="handlers/handler.php" method="POST">

<h1> Login </h1>
<label>Email<br>
    <input class="input_field" type="email" name="email" placeholder="Enter Email" required>
</label><br>

<label>Password<br>
    <input class="input_field" type="password" name="password" placeholder="Enter password" required>
    <br>
    <a href="../ForgotPassword/forgotPass.php" class="fPass">forgot password...</a>
    <br>
</label>

<br><br>

<button type="submit" class="submit-button"> submit</button>

</form>

      </div>


<footer>
    <div class="container">
       

      <div class="footerNav">
        <ul>
          <li><a href="http://localhost/MLB_04.02_08_IWT/Aaqib/contact-us.php">Contact us</a></li>
          <li><a href="http://localhost/MLB_04.02_08_IWT/Aaqib/termsandcondition.html">Terms & Conditions</a></li>
          <li><a href="http://localhost/MLB_04.02_08_IWT/Thanis/privacy-policy.html">Privacy Policy</a></li>
        </ul>

      </div>

    </div>
    <div class="footerbottom">
      <p> Ceylon Insurance. Copyright © 2024. All Rights Reserved </p>
    </div>
  </footer>


  </body>
  </html>
