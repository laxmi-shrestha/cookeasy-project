<?php
session_start();
require_once "config/db.php";
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['login_btn']))
        {
       
       $Username = $_POST['Username'];
       $Email = $_POST['Email'];
       $Password = $_POST['Password'];
       
       $users = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $found = false;

    foreach ($users as $userLine) {

        list($name, $savedEmail, $savedPassword,$role) = explode("|", $userLine);

        // Check if email matches
        if ($Email ===$savedEmail  && $Username === $name) {

            // Verify the password
            if (password_verify($Password, $savedPassword)) {

                // Store session data
                $_SESSION['Username'] = $name;
                $_SESSION['Email'] = $savedEmail;
                $_SESSION['role'] = $role;

                    if($role === 'admin'){
                        header("Location: dashboard/admin/admin.php");
                    } else {
                        header("Location: index.php");
                    }
                exit();
            }

           
        }
    }

    if (!$found) {
        echo "<script>
        alert('Invalid email or password');
        </script>";
    }

    }
    
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN PAGE</title>
    <link rel="stylesheet" href="login.css">
 
</head>
<body>
    <div class="background">
    <div>
    <form action="" method="POST">
        <h1>Cook Easy </h1>
        <div class="form">
            <div class="group">
            <label for="Username">Username:</label>
            <input type="text" id="Username" name="Username">
            </div>
             <div  class="group">
            <label for="Email">Email:</label>
            <input type="text" id="Email" name="Email">
            </div>
             <div  class="group">
            <label for="Password">Password:</label>
            <input type="password" id="Password" name="Password">
            </div>

        </div>
    </div>
        <br>
        <div class="button">
            
            <input type="submit" value="login" name="login_btn">
        </div>
            <div class="footer">Doesn't have an account? <br> <a href="register.php">Register</a></div>

       
    </form>
</div>

    
</body>
</html>