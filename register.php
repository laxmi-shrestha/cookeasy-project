<?php
session_start();
// When form submitted
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Read All Users (users.txt)
    $users = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $duplicate = false;
    foreach ($users as $userLine) {
        list($savedName, $savedEmail, $savedPassword) = explode("|", $userLine);
        if ($email === $savedEmail) {
            $duplicate = true;
            break;
        }
    }
    if ($duplicate) {
       echo"Email Already Registered";
     } else{
    

    // Prepare data to save
    $data = $name . "|" . $email . "|" . $password . "\n";

    // Save to users.txt file
    file_put_contents("users.txt", $data, FILE_APPEND);
     header("Location: /login.php");
    exit();
        }
    }

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="register.css">   
</head>
<body>
    <div class="background">
    
    <h2>Create Account</h2>

    <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit" name="submit">Register</button><br>
    <div class="footer">Already have an account? <br> <a href="login.php">Login</a>
</div>
</div>

</form>

</body>
</html>
