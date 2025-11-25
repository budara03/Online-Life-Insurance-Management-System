<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homepage/Ceylon Insurance </title>
  <link rel="stylesheet" href="Home.css">
  <link rel="stylesheet" href="../Header-Footer/naviandfooter.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>

  <header>
    <div class="navbar">
      <img src ="logo.jpg">
      <ul class="link">
        <li> <a href="Home.php">Home</a></li>
        <li> <a href="../../Thakkif/Our Products/Our_Products.html">Our Product</a></li>
        <li> <a href="../FAQ/newFAQ.php">FAQ</a></li>
        <li> <a href="../../Thakkif/Benificiary Update Form/Benificiary_Update_Form.html">Beneficiary Update Form</a></li>
        <li> <a href="../../Aaqib/about.php">About us</a></li>
        <li> <a href="../../Thanis/claim.php">Claim Submission</a></li>
        <li> <a href="../Payment/payment.php">Pay Online</a></li>
      </ul>
      <a href="/IT23222236/login/login.php"><button class="bntlogin-popup">Login</button></a>
      <a href="/IT23222236/register/inshurance(signup).php"><button class="bntsignup-popup">Sign up</button></a>
        <a href="../Editprofile/Editprofile.php">
            <img  class="ABD" src="profile-user.png" alt="edit profile image">
        </a>

    </div>
  </header>

  <div class="slider-container">
    <div class="slide">
      <img src="Cy.png" alt="Image 1">
    </div>
    <div class="slide">
      <img src="pexels-mikhail-nilov-8297425.jpg"alt="Image 2">
    </div>
    <div class="slide">
      <img src="natalya-zaritskaya-SIOdjcYotms-unsplash.jpg" alt="Image 3">
    </div>
    <div class="slide">
          <img src="pexels-kampus-8441854.jpg" alt="Image 4">
      </div>
      <div class="slide">
          <img src="pexels-cottonbro-7716955.jpg" alt="Image 5">
      </div>
      <div class="slide">
          <img src="pexels-cottonbro-3951628.jpg" alt="Image 5">
      </div>

  </div>
  </div>
  <section id="sec">
    <div class="services">
      <h2 class="stitle"> Our Services</h2>
      <div class="box-container">
        <div class="box">
          <img src="verified.png" class="images">
          <h3 class="img_txt">Protection</h3>
        </div>
        <div class="box">
          <img src="contribute.png" class="images">
          <h3 class="img_txt">Retirement</h3>
        </div>
        <div class="box">
          <img src="healthcare.png" class="images">
          <h3 class="img_txt">Health Care</h3>
        </div>
        <div class="box">
          <img src="benefit.png" class="images">
          <h3 class="img_txt">Optional Benefits</h3>
        </div>

      </div>
  </section>
  <footer>
    <div class="container">
       
      <div class="socialicons">
        <a href=""><i class="fa-brands fa-facebook" ></i></a>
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

  
  <script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
      let slides = document.getElementsByClassName("slide");

      // Hide all slides
      for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
      }

      // Increment slideIndex and display the corresponding slide
      slideIndex++;
      if (slideIndex > slides.length) { slideIndex = 1 }
      slides[slideIndex - 1].style.display = "block";

      // Change slide every 3 seconds (adjust as needed)
      setTimeout(showSlides, 3000);
    }
  
  </script>


</body>

</html>