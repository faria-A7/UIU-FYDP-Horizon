<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $email = $_POST['email'];
    $password = $_POST['password'];


    $stmt = $conn->prepare("SELECT * FROM faculty WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        
        if ($row['password'] === md5($password)) {
            // Authentication successful
            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $email;

            header("Location: tHome.php");
            exit();
        } else {
          
            $error_msg = "Incorrect password";
            echo "<script>alert('$error_msg');</script>";
        }
    } else {
      
        $error_msg = "Incorrect username or password";
        echo "<script>alert('$error_msg');</script>";
    }
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
  <link rel="stylesheet" href="./admin.css">
</head>
<body>
<div id="login-form-wrap">
  <h2>Login</h2>
  <form id="login-form" method="post" action="">
    <p>
      <input type="text" id="email" name="email" placeholder="Email" required>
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