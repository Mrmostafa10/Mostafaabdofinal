<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['id'])) {
  echo "<p style='color:red;'>The Product Not Selected</p>";
  exit;
}

$product_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$delete = mysqli_query($conn, "DELETE FROM products WHERE id = $product_id AND user_id = $user_id");

if ($delete && mysqli_affected_rows($conn) > 0) {
  echo "<p style='color:green;'>The Product deleted Successfully</p>";
} else {
  echo "<p style='color:red;'> Can't delete , Not Found OR Not include in this User</p>";
}

header("Refresh:2; URL=dashboard.php");
exit;
?>