<?php
include('db.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
  if (mysqli_num_rows($check) > 0) {
    echo "<p style='color:red;'>This Email Already registered</p>";
  } else {
    $insert = mysqli_query($conn, "INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$password')");
    if ($insert) {
      echo "<p style='color:green;'>registration Successful ; Now you can Sign in </p>";
    } else {
      echo "<p style='color:red;'>Something Wrong</p>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="stylereg.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Modern+Antiqua&display=swap" rel="stylesheet">

  <title>Create New User</title>
</head>
<body>
   <div class=container>
<h1>Create New User</h1>
  </div>
  <form method="POST" action="">
    <label>Full Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Your E-mail</label><br>
    <input type="email" name="email" required><br><br>

    <label>Your Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
  </form>
  <p>Already have account<a href="login.php"> Sign in</a></p>
</body>
</html>