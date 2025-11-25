<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="forgotPass.css">
</head>
<body  background="putha.jpeg">

<div class="container">
    <form action="fphandller.php" method="post">

        <h2>Forgot Password</h2>

        <div class="form-group">
            <label for="email">Email Address:</label>
            <input type="email"  name="email" required>
        </div>

        <div class="form-group">
            <label for="password">Old Password:</label>
            <input type="password"   name="Opass" required>
        </div>

        <div class="form-group">
            <label for="newpassword">New password:</label>
            <input type="password"  name="Npass" required>
        </div>

        <div>
            <label for="reenter">Re-enter Password</label>
            <input type="password" name="Rpass" required>
        </div>

        <div>
            <lable for="enter">Submit</lable>
            <input type="submit" name="btn">
        </div>

    </form>
</div>
</body>
</html>
