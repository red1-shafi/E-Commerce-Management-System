<?php
require_once "../config/database.php";

$sql = "SELECT Product.Product_ID, Product.Product_Name, Product.Price,
               Product.Description, Product.Stock_Quantity,
               Category.Category_Name
        FROM Product
        JOIN Category ON Product.Category_ID = Category.Category_ID
        ORDER BY Product.Product_ID";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <a href="../index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="place_order.php">Place Order</a>
    <a href="orders.php">Orders</a>
    <a href="../admin/dashboard.php">Admin</a>
</nav>

<div class="container">
<h1>Products</h1>
<table>
<tr>
    <th>ID</th><th>Product</th><th>Category</th><th>Price</th>
    <th>Description</th><th>Stock</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['Product_ID'] ?></td>
    <td><?= htmlspecialchars($row['Product_Name']) ?></td>
    <td><?= htmlspecialchars($row['Category_Name']) ?></td>
    <td><?= number_format($row['Price'], 2) ?></td>
    <td><?= htmlspecialchars($row['Description']) ?></td>
    <td><?= $row['Stock_Quantity'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
