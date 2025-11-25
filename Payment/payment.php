<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paymentpage</title>
    <link rel="stylesheet" href="../Header-Footer/naviandfooter.css">
    <link rel="stylesheet" href="payment.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    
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
                <li> <a href="payment.php">Pay Online</a></li>
                </ul> 
                <a href="../../IT23222236/login/login.php"><button class="bntlogin-popup">Login</button></a>
                <a href="../../IT23222236/register/inshurance(signup).php"><button class="bntsignup-popup">Sign up</button></a>


        </div>
    </header>
    <div class="container1">
        <form action="paymentdata.php" method="post">
            <div class ="prow">
                <div class ="column">

           
            <h3 class="title">Payment</h3>
            <div class="inputBox">
                <label for="Nameincard">Name on Card</label>
                <input type ="text" id="Nameincard" name= "nameincard" placeholder="Risini Budara">
            </div>

            <div class="inputBox">
                <label for = "Number" >Credit Card Number :</label>
                <input type ="Number" id="Number" name="Number" placeholder="1111 2222 3333 4444">
            </div>
          
            <div class="flex">
               
    
                   
                <div class="inputBox">
                    <label for = "exdate" >Expiry Date :</label>
                    <input type ="text" id="expdate" name="expdate" placeholder="Year/Month/Day">
                </div>
                
                    <div class="inputBox">
                        <label for = "cvv" >CVV :</label>
                        <input type ="Number" id="cvv" name = "cvv" placeholder="123">
                    </div>
                    
            </div>
            <div class="inputBox">
                     <span>Accepted Cards</span>
                <img src="th.jpg" alt="">

            </div>
                    <button type="Paynow" value = "pay" class="sbtn">Pay Now</button>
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