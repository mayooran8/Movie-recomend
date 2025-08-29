<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $result = $conn->query("SELECT * FROM admins WHERE username='$user' AND password='$pass'");
    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $user;
        header("Location: admin page.php");
        exit;
    } else {
        $error = "Invalid login!";
    }
}
?>

<html>
     <head>
        <title> Admin_login</title>
        <meta name = "viewport" content="width = device-width, initial-scale=1">
        <!--Bootstrap css-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <!---Custom css-->
        <link rel="stylesheet" href="styles/style_login.css">
     </head>
     <body>
        <div>
         <?php include 'header.html'; ?>
        </div>
      
        <div class="container card shadow p-4 login-card ">
         <h2>Admin Login</h2>
         <form method="POST" class="form">
            <label class="form-label" for="username" >Email :
            <input required="" class="form-control" type="text" name="username" id="username" placeholder="your user name">
            </label> 


            <label class="form-label" for="password">Password: 
            <input required="" class="form-control" type="password" name="password" id="password" placeholder="your password">
            </label>

            <br><br>
            
            <input class="login-button" type="submit" value="Sign in">
             <?php if (!empty($error)) echo "<p class='text-danger mt-2'>$error</p>"; ?>
         </form>
        </div>
      <div>
        <?php include 'footer.html'; ?>
            </div>
            </body>
</html>