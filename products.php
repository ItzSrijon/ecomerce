<?php
require 'db.php';
requireLogin();
$message = "";

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM Product WHERE Product_ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "Product deleted.";
    } else {
        $message = "Cannot delete: this product is used in an existing order.";
    }
}

$sql = "SELECT p.Product_ID, p.Product_Name, p.Brand, p.Price, p.Stock_Quantity,
               p.Availability_Status, c.Category_Name, s.Company_Name
        FROM Product p
        JOIN Category c ON p.Category_ID = c.Category_ID
        JOIN Supplier s ON p.Supplier_ID = s.Supplier_ID
        ORDER BY p.Product_ID";
$products = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>
<h2>Product Management</h2>

<p>Logged in as <b><?= htmlspecialchars($_SESSION['username']) ?></b> |
   <a href="logout.php">Logout</a></p>

<p style="color:red;"><?= htmlspecialchars($message) ?></p>

<a href="product_form.php">+ Add New Product</a><br><br>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Brand</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
        <th>Category</th>
        <th>Supplier</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($products)): ?>
    <tr>
        <td><?= $row['Product_ID'] ?></td>
        <td><?= htmlspecialchars($row['Product_Name']) ?></td>
        <td><?= htmlspecialchars($row['Brand']) ?></td>
        <td><?= $row['Price'] ?></td>
        <td><?= $row['Stock_Quantity'] ?></td>
        <td><?= $row['Availability_Status'] ?></td>
        <td><?= htmlspecialchars($row['Category_Name']) ?></td>
        <td><?= htmlspecialchars($row['Company_Name']) ?></td>
        <td>
            <a href="product_form.php?id=<?= $row['Product_ID'] ?>">Edit</a> |
            <a href="products.php?delete=<?= $row['Product_ID'] ?>"
               onclick="return confirm('Delete this product?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>