<?php
include('db.php');
session_start();


if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $product_name = $_POST['product_name'];
  $quantity = intval($_POST['quantity']);
  $price = floatval($_POST['price']);
  $user_id = $_SESSION['user_id'];

  $insert = mysqli_query($conn, "INSERT INTO products (user_id, product_name, quantity, price) VALUES ($user_id, '$product_name', $quantity, $price)");

  if ($insert) {
    echo "<p style='color:green;'>The Product Add Successfully</p>";
  } else {
    echo "<p style='color:red;'>Something Wrong Please Try again</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="styleadd.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Modern+Antiqua&display=swap" rel="stylesheet">

  <title>Add Product</title>
</head>
<body>
    <div class=container>
<h1>➕ Add New Product</h1>
  </div>
  
  <form method="POST" action="">
    <label>Product name </label><br>
    <input type="text" name="product_name" required><br><br>

    <label>Quantity </label><br>
    <input type="number" name="quantity" min="1" required><br><br>

    <label>Price </label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <button type="submit">Save</button>
  </form>

  <br>
  <a href="dashboard.php">🔙 Back to Dashboard </a>
</body>
</html>