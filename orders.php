<?php
require_once "../config/database.php";

$customer_id = isset($_GET['customer_id']) ? (int)$_GET['customer_id'] : 0;

$customers = $conn->query("SELECT * FROM Customer ORDER BY Customer_Name");

$sql = "SELECT Orders.Order_ID, Customer.Customer_Name, Orders.Order_Date,
               SUM(Product.Price * Order_Details.Quantity) AS Total_Value,
               Payment.Payment_Status, Delivery.Delivery_Status
        FROM Orders
        JOIN Customer ON Orders.Customer_ID = Customer.Customer_ID
        JOIN Order_Details ON Orders.Order_ID = Order_Details.Order_ID
        JOIN Product ON Order_Details.Product_ID = Product.Product_ID
        LEFT JOIN Payment ON Orders.Order_ID = Payment.Order_ID
        LEFT JOIN Delivery ON Orders.Order_ID = Delivery.Order_ID";

if ($customer_id > 0) {
    $sql .= " WHERE Orders.Customer_ID = $customer_id";
}

$sql .= " GROUP BY Orders.Order_ID, Customer.Customer_Name, Orders.Order_Date,
          Payment.Payment_Status, Delivery.Delivery_Status
          ORDER BY Orders.Order_ID";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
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
<h1>Orders</h1>

<form method="get" class="filter">
    <label>Show orders of a customer:</label>
    <select name="customer_id">
        <option value="0">All Customers</option>
        <?php while ($c = $customers->fetch_assoc()): ?>
            <option value="<?= $c['Customer_ID'] ?>" <?= $customer_id == $c['Customer_ID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['Customer_Name']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Search</button>
</form>

<table>
<tr>
    <th>Order ID</th><th>Customer</th><th>Date</th><th>Total Value</th>
    <th>Payment</th><th>Delivery</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['Order_ID'] ?></td>
    <td><?= htmlspecialchars($row['Customer_Name']) ?></td>
    <td><?= $row['Order_Date'] ?></td>
    <td><?= number_format($row['Total_Value'], 2) ?></td>
    <td><?= htmlspecialchars($row['Payment_Status']) ?></td>
    <td><?= htmlspecialchars($row['Delivery_Status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
