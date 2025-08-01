<?php
include('db.php');

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  
  $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    
   
    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['full_name'];
      echo "<p style='color:green;'>Successful</p>";
      header("Location: dashboard.php");
      exit;
    } else {
      echo "<p style='color:red;'>Wrong Password</p>";
    }
  } else {
    echo "<p style='color:red;'>This Email not register</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="stylelog.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Modern+Antiqua&display=swap" rel="stylesheet">

  <title>Sign in</title>
</head>
<body>
  <div class=container>
<h1>Welcome to my Site</h1>
  </div>
  <h2>Sign in</h2>
  <form method="POST" action="">
    <label>E-mail</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Sign in</button>
  </form>
  <p>Don't have account<a href="register.php"> Register</a></p>
</body>
</html>