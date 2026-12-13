<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["product_id"];
    $name = $conn->real_escape_string($_POST["product_name"]);
    $price = (float)$_POST["price"];
    $description = $conn->real_escape_string($_POST["description"]);
    $stock = (int)$_POST["stock_quantity"];
    $category = (int)$_POST["category_id"];

    $sql = "INSERT INTO Product
            (Product_ID, Product_Name, Price, Description, Stock_Quantity, Category_ID)
            VALUES ($id, '$name', $price, '$description', $stock, $category)";

    if ($conn->query($sql)) {
        $message = "Product added successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$categories = $conn->query("SELECT * FROM Category ORDER BY Category_Name");
$products = $conn->query("
    SELECT Product.*, Category.Category_Name
    FROM Product
    JOIN Category ON Product.Category_ID = Category.Category_ID
    ORDER BY Product.Product_ID
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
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
<h1>Manage Products</h1>

<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>

<form method="post">
    <input type="number" name="product_id" placeholder="Product ID" required>
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="text" name="description" placeholder="Description">
    <input type="number" name="stock_quantity" placeholder="Stock Quantity" required>
    <select name="category_id" required>
        <?php while ($c = $categories->fetch_assoc()): ?>
            <option value="<?= $c['Category_ID'] ?>"><?= htmlspecialchars($c['Category_Name']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Add Product</button>
</form>

<h2>Product List</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th></tr>
<?php while ($p = $products->fetch_assoc()): ?>
<tr>
    <td><?= $p['Product_ID'] ?></td>
    <td><?= htmlspecialchars($p['Product_Name']) ?></td>
    <td><?= htmlspecialchars($p['Category_Name']) ?></td>
    <td><?= $p['Price'] ?></td>
    <td><?= $p['Stock_Quantity'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
