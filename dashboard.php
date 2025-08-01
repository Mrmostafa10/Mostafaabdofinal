<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE user_id = $user_id");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="styledash.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Modern+Antiqua&display=swap" rel="stylesheet">

  <title>Dashboard</title>
</head>
<body>
  <h2> Welcome : <?php echo $user_name; ?></h2>
  <p><a href="logout.php">Sign out</a></p>
  <h3> Yout Items</h3>

  <table border="1" cellpadding="10">
    <tr>
      <th>Product name</th>
      <th>Quantity</th>
      <th>price</th>
      <th>Option</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['product_name']; ?></td>
      <td><?php echo $row['quantity']; ?></td>
      <td><?php echo $row['price']; ?> e.g </td>
      <td>
        <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit </a> |
        <a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm(' are you sure ?')">Delete</a>
      </td>
    </tr>
    <?php } ?>
  </table>

  <br>
  <div class="add">
<a href="add_product.php">➕ Add New Product</a>
  </div>
  
</body>
</html>