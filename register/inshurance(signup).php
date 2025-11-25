 <?php
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="insurance(signup).css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />



</head>

<body>

  <header>
    <div class="navbar">
      <img src="assets/images/inLgo.jpg">
      <ul class="link">
        <li> <a href="../../IT23222786/Home/Home.php">Home</a></li>
        <li> <a href="../../Thakkif/Our Products/Our_Products.html">Our Product</a></li>
        <li> <a href="../../IT23222786/FAQ/newFAQ.php">FAQ</a></li>
        <li> <a href="../../Thakkif/Benificiary Update Form/Benificiary_Update_Form.html">Beneficiary Update From</a></li>
        <li> <a href="../../Aaqib/about.php">About us</a></li>
        <li> <a href="../../Thanis/claim.php">Claim Submission</a></li>
        <li> <a href="../../IT23222786/Payment/payment.php">Pay Online</a></li>
      </ul>
      <a href="../login/login.php"><button class="bntlogin-popup">Login</button></a>
      <a href=""><button class="bntsignup-popup">Sign up</button></a>
    </div>
  </header>

  <div class="Regform">
    <form class="form1" action="registerhandler.php" method="POST">
      <h1> SignUp</h1>





        <label>
            user name<br>
            <input ="text" name="uname" placeholder="Enter user name">
        </label><br>

        <label>
            Email<br>
            <input ="text" name="email" placeholder="Enter email">
        </label><br>

        <label>
            Password <br>
            <input ="text" name="password" placeholder="Enter password">
        </label><br>



      <div class="agree">
        <div>
            <input type="checkbox">
        </div>
        <div>
          <span class="span">I Agree to <a href="http://localhost/MLB_04.02_08_IWT/Aaqib/termsandcondition.html">Terms and conditons</a></span>
        </div>
      </div>

      <div class="btn">
        <button type="submit">Register</button>
      </div>

      <div class="textp">
        <div>
          <p class="span">Already have An Account ?<a href="#">&nbsp;&nbsp;Sign In</a></p>
        </div>
        <div>
          <a href="#">
            <p>Forgot Password?</p>
          </a>
        </div>
      </div>
    </form>
  </div>

  <footer>
    <div class="container">

      <div class="socialicons">
        <a href=""><i class="fa-brands fa-facebook"></i></a>
        <a href=""><i class="fa-brands fa-instagram"></i></a>
        <a href=""><i class="fa-brands fa-linkedin"></i></a>
      </div>
      <div class="footerNav">
        <ul>
          <li><a href="http://localhost/MLB_04.02_08_IWT/Aaqib/contact-us.php">Contact us</a></li>
          <li><a href="#">Terms & Conditions</a></li>
          <li><a href="http://localhost/MLB_04.02_08_IWT/Thanis/privacy-policy.html">Privacy Policy</a></li>
        </ul>

      </div>

    </div>
    <div class="footerbottom">
      <p> Ceylon Insurance. Copyright © 2024. All Rights Reserved</p>
    </div>
  </footer>
  <img src="assets/images/putha.jpeg">
</body>

</html>