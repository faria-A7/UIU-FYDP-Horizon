<?php
session_start();

include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password']; 

    // Check if the entered credentials match an admin record in the database
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        // Authentication successful
        $_SESSION['username'] = $username;
        header("Location: Admin.php");
        exit();
    } else {
        // Authentication failed
        $error_msg = "Incorrect username or password";
        echo "<script>alert('$error_msg');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
  <link rel="stylesheet" href="./admin.css">
</head>
<body>
<div id="login-form-wrap">
  <h2>Login</h2>
  <form id="login-form" method="post" action="">
    <p>
      <input type="text" id="username" name="username" placeholder="Username" required>
      <i class="validation"><span></span><span></span></i>
    </p>
    <p>
      <input type="password" id="password" name="password" placeholder="Password" required>
      <i class="validation"><span></span><span></span></i>
    </p>
    <p>
      <input type="submit" id="login" value="Login">
    </p>
  </form>
  <div id="create-account-wrap">
    <!-- <p>Not a member? <a href="#">Create Account</a><p> -->
  </div><!--create-account-wrap-->
</div><!--login-form-wrap-->
</body>
</html>
