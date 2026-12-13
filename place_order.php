<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = (int)$_POST["order_id"];
    $customer_id = (int)$_POST["customer_id"];
    $product_id = (int)$_POST["product_id"];
    $quantity = (int)$_POST["quantity"];
    $payment_method = $_POST["payment_method"];
    $address = $_POST["address"];

    $date = date("Y-m-d");

    $check_order = $conn->query("SELECT Order_ID FROM Orders WHERE Order_ID = $order_id");
    if ($check_order->num_rows > 0) {
        $message = "Order ID already exists. Please use another ID.";
    } elseif ($quantity <= 0) {
        $message = "Quantity must be greater than 0.";
    } else {
        $conn->query("INSERT INTO Orders VALUES ($order_id, $customer_id, '$date')");

        if ($conn->error) {
            $message = "Could not create order: " . $conn->error;
        } else {
            $conn->query("INSERT INTO Order_Details VALUES ($order_id, $product_id, $quantity)");
            $conn->query("INSERT INTO Payment (Payment_ID, Order_ID, Payment_Method, Payment_Status)
                          VALUES ($order_id, $order_id, '$payment_method', 'Pending')");
            $conn->query("INSERT INTO Delivery (Delivery_ID, Order_ID, Delivery_Address, Delivery_Status)
                          VALUES ($order_id, $order_id, '$address', 'Pending')");

            $message = "Order placed successfully.";
        }
    }
}

$customers = $conn->query("SELECT * FROM Customer ORDER BY Customer_Name");
$products = $conn->query("SELECT * FROM Product ORDER BY Product_Name");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Place Order</title>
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

<div class="container small">
<h1>Place Order</h1>

<?php if ($message): ?>
<div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post">
    <label>Order ID</label>
    <input type="number" name="order_id" required>

    <label>Customer</label>
    <select name="customer_id" required>
        <?php while ($c = $customers->fetch_assoc()): ?>
            <option value="<?= $c['Customer_ID'] ?>">
                <?= htmlspecialchars($c['Customer_Name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Product</label>
    <select name="product_id" required>
        <?php while ($p = $products->fetch_assoc()): ?>
            <option value="<?= $p['Product_ID'] ?>">
                <?= htmlspecialchars($p['Product_Name']) ?> - <?= $p['Price'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantity</label>
    <input type="number" name="quantity" min="1" required>

    <label>Payment Method</label>
    <select name="payment_method">
        <option>Cash</option>
        <option>Card</option>
        <option>Mobile Banking</option>
    </select>

    <label>Delivery Address</label>
    <input type="text" name="address" required>

    <button type="submit">Place Order</button>
</form>

<p><strong>Note:</strong> This simple version places one product in an order. The database itself supports multiple products per order through Order_Details.</p>
</div>
</body>
</html>
