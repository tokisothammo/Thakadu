<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied");
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
<h1>Welcome Admin</h1>
<ul>
    <li><a href="products.php">Manage Products</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>
</body>
</html>
