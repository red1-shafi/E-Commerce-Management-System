<?php
require_once "../config/database.php";

$products = $conn->query("SELECT COUNT(*) AS total FROM Product")->fetch_assoc()['total'];
$customers = $conn->query("SELECT COUNT(*) AS total FROM Customer")->fetch_assoc()['total'];
$orders = $conn->query("SELECT COUNT(*) AS total FROM Orders")->fetch_assoc()['total'];
$categories = $conn->query("SELECT COUNT(*) AS total FROM Category")->fetch_assoc()['total'];

$best = $conn->query("
    SELECT Product.Product_Name, SUM(Order_Details.Quantity) AS Total_Sold
    FROM Order_Details
    JOIN Product ON Order_Details.Product_ID = Product.Product_ID
    GROUP BY Product.Product_ID, Product.Product_Name
    ORDER BY Total_Sold DESC
    LIMIT 5
");

$customers_top = $conn->query("
    SELECT Customer.Customer_Name,
           SUM(Product.Price * Order_Details.Quantity) AS Total_Purchase
    FROM Customer
    JOIN Orders ON Customer.Customer_ID = Orders.Customer_ID
    JOIN Order_Details ON Orders.Order_ID = Order_Details.Order_ID
    JOIN Product ON Order_Details.Product_ID = Product.Product_ID
    GROUP BY Customer.Customer_ID, Customer.Customer_Name
    ORDER BY Total_Purchase DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <a href="../index.php">Home</a>
    <a href="../customer/products.php">Products</a>
    <a href="../customer/orders.php">Orders</a>
    <a href="dashboard.php">Admin</a>
    <a href="manage_products.php">Manage Products</a>
    <a href="manage_categories.php">Manage Categories</a>
    <a href="manage_status.php">Payment/Delivery</a>
</nav>

<div class="container">
<h1>Admin Dashboard</h1>

<div class="cards">
    <div class="card"><h2><?= $products ?></h2><p>Products</p></div>
    <div class="card"><h2><?= $categories ?></h2><p>Categories</p></div>
    <div class="card"><h2><?= $customers ?></h2><p>Customers</p></div>
    <div class="card"><h2><?= $orders ?></h2><p>Orders</p></div>
</div>

<h2>Best-Selling Products</h2>
<table>
<tr><th>Product</th><th>Quantity Sold</th></tr>
<?php while ($row = $best->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['Product_Name']) ?></td>
    <td><?= $row['Total_Sold'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<h2>Customers by Total Purchase</h2>
<table>
<tr><th>Customer</th><th>Total Purchase</th></tr>
<?php while ($row = $customers_top->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['Customer_Name']) ?></td>
    <td><?= number_format($row['Total_Purchase'], 2) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
