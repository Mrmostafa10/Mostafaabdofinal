<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['id'])) {
  echo "<p style='color:red;'>The Product Not Found</p>";
  exit;
}

$product_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id AND user_id = $user_id");
if (mysqli_num_rows($result) !== 1) {
  echo "<p style='color:red;'>The Prouduct Not Found OR Not include in this User</p>";
  exit;
}

$product = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['product_name'];
  $quantity = intval($_POST['quantity']);
  $price = floatval($_POST['price']);

  $update = mysqli_query($conn, "UPDATE products SET product_name='$name', quantity=$quantity, price=$price WHERE id=$product_id");

  if ($update) {
    echo "<p style='color:green;'>✅ Update Successful</p>";
    $product['product_name'] = $name;
    $product['quantity'] = $quantity;
    $product['price'] = $price;
  } else {
    echo "<p style='color:red;'> Update Failed </p>";
  }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="styleedit.css">
  <title>Edit Product</title>
</head>
<body>
      <div class=container>
<h1>Edit Product</h1>
  </div>
  <form method="POST" action="">
    <label>Product Name </label><br>
    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required><br><br>

    <label>Quantity </label><br>
    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required><br><br>

    <label>Price </label><br>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required><br><br>

    <button type="submit">Save Changes</button>
  </form>

  <br>
  <a href="dashboard.php">🔙 Back to Dashboard </a>
</body>
</html>