<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = (int)$_POST["order_id"];
    $payment_status = $conn->real_escape_string($_POST["payment_status"]);
    $delivery_status = $conn->real_escape_string($_POST["delivery_status"]);

    $conn->query("UPDATE Payment SET Payment_Status = '$payment_status' WHERE Order_ID = $order_id");
    $conn->query("UPDATE Delivery SET Delivery_Status = '$delivery_status' WHERE Order_ID = $order_id");

    $message = "Status updated.";
}

$orders = $conn->query("
    SELECT Orders.Order_ID, Customer.Customer_Name,
           Payment.Payment_Status, Delivery.Delivery_Status
    FROM Orders
    JOIN Customer ON Orders.Customer_ID = Customer.Customer_ID
    LEFT JOIN Payment ON Orders.Order_ID = Payment.Order_ID
    LEFT JOIN Delivery ON Orders.Order_ID = Delivery.Order_ID
    ORDER BY Orders.Order_ID
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment and Delivery</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <a href="../index.php">Home</a>
    <a href="dashboard.php">Admin</a>
    <a href="manage_products.php">Products</a>
    <a href="manage_categories.php">Categories</a>
    <a href="manage_status.php">Payment/Delivery</a>
</nav>

<div class="container">
<h1>Payment and Delivery Status</h1>

<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>

<table>
<tr><th>Order</th><th>Customer</th><th>Payment</th><th>Delivery</th><th>Action</th></tr>
<?php while ($o = $orders->fetch_assoc()): ?>
<tr>
    <form method="post">
        <td>
            <?= $o['Order_ID'] ?>
            <input type="hidden" name="order_id" value="<?= $o['Order_ID'] ?>">
        </td>
        <td><?= htmlspecialchars($o['Customer_Name']) ?></td>
        <td>
            <select name="payment_status">
                <option <?= $o['Payment_Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option <?= $o['Payment_Status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
            </select>
        </td>
        <td>
            <select name="delivery_status">
                <option <?= $o['Delivery_Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option <?= $o['Delivery_Status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                <option <?= $o['Delivery_Status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
            </select>
        </td>
        <td><button type="submit">Update</button></td>
    </form>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
