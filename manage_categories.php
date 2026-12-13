<?php
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["category_id"];
    $name = $conn->real_escape_string($_POST["category_name"]);

    if ($conn->query("INSERT INTO Category VALUES ($id, '$name')")) {
        $message = "Category added successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$categories = $conn->query("SELECT * FROM Category ORDER BY Category_ID");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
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

<div class="container small">
<h1>Manage Categories</h1>

<?php if ($message): ?><div class="message"><?= htmlspecialchars($message) ?></div><?php endif; ?>

<form method="post">
    <input type="number" name="category_id" placeholder="Category ID" required>
    <input type="text" name="category_name" placeholder="Category Name" required>
    <button type="submit">Add Category</button>
</form>

<table>
<tr><th>ID</th><th>Category</th></tr>
<?php while ($c = $categories->fetch_assoc()): ?>
<tr>
    <td><?= $c['Category_ID'] ?></td>
    <td><?= htmlspecialchars($c['Category_Name']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
