<?php
require_once "config/database.php";

$product_count = $conn->query("SELECT COUNT(*) AS total FROM Product")->fetch_assoc()['total'];
$customer_count = $conn->query("SELECT COUNT(*) AS total FROM Customer")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) AS total FROM Orders")->fetch_assoc()['total'];
$category_count = $conn->query("SELECT COUNT(*) AS total FROM Category")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="index.php">Home</a>
    <a href="customer/products.php">Products</a>
    <a href="customer/place_order.php">Place Order</a>
    <a href="customer/orders.php">Orders</a>
    <a href="admin/dashboard.php">Admin</a>
</nav>

<div class="container">
    <h1>E-Commerce Management System</h1>
    <p>Simple DBMS project for managing customers, products, orders, payments and deliveries.</p>

    <div class="cards">
        <div class="card"><h2><?= $product_count ?></h2><p>Products</p></div>
        <div class="card"><h2><?= $category_count ?></h2><p>Categories</p></div>
        <div class="card"><h2><?= $customer_count ?></h2><p>Customers</p></div>
        <div class="card"><h2><?= $order_count ?></h2><p>Orders</p></div>
    </div>

    <h2>Project Functions</h2>
    <ul>
        <li>Store customer and product information</li>
        <li>Maintain categories and orders</li>
        <li>Store order details</li>
        <li>Manage payment and delivery status</li>
        <li>Calculate order totals</li>
        <li>Find best-selling products</li>
        <li>Generate category-wise information</li>
        <li>Find customers with the highest purchase amounts</li>
    </ul>
</div>
</body>
</html>
