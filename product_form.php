<?php
require 'db.php';
requireLogin();
$message = "";
$editing = isset($_GET['id']);
$id = $editing ? (int) $_GET['id'] : 0;

$product = [
    'Product_Name'        => '',
    'Brand'               => '',
    'Price'               => '',
    'Stock_Quantity'      => 0,
    'Description'         => '',
    'Availability_Status' => 'Available',
    'Category_ID'         => '',
    'Supplier_ID'         => ''
];

if ($editing) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM Product WHERE Product_ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $found = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($found) {
        $product = $found;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']);
    $brand  = trim($_POST['brand']);
    $price  = (float) $_POST['price'];
    $stock  = (int) $_POST['stock'];
    $desc   = trim($_POST['description']);
    $status = $_POST['status'];
    $catId  = (int) $_POST['category_id'];
    $supId  = (int) $_POST['supplier_id'];

    if ($name === '' || $brand === '') {
        $message = "Name and brand are required.";
    } elseif ($price <= 0) {
        $message = "Price must be greater than 0.";
    } elseif ($stock < 0) {
        $message = "Stock cannot be negative.";
    } else {
        if ($editing) {
            $stmt = mysqli_prepare($conn,
                "UPDATE Product SET Product_Name=?, Brand=?, Price=?, Stock_Quantity=?,
                 Description=?, Availability_Status=?, Category_ID=?, Supplier_ID=?
                 WHERE Product_ID=?");
            mysqli_stmt_bind_param($stmt, "ssdissiii",
                $name, $brand, $price, $stock, $desc, $status, $catId, $supId, $id);
        } else {
            $stmt = mysqli_prepare($conn,
                "INSERT INTO Product (Product_Name, Brand, Price, Stock_Quantity,
                 Description, Availability_Status, Category_ID, Supplier_ID)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssdissii",
                $name, $brand, $price, $stock, $desc, $status, $catId, $supId);
        }

        if (mysqli_stmt_execute($stmt)) {
            header("Location: products.php");
            exit;
        } else {
            $message = "Could not save product. Check your input.";
        }
    }
}

// Dropdown data
$categories = mysqli_query($conn, "SELECT Category_ID, Category_Name FROM Category");
$suppliers  = mysqli_query($conn, "SELECT Supplier_ID, Company_Name FROM Supplier");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $editing ? 'Edit' : 'Add' ?> Product</title>
</head>
<body>
<h2><?= $editing ? 'Edit Product' : 'Add New Product' ?></h2>

<p><a href="products.php">Back to products</a></p>
<p style="color:red;"><?= htmlspecialchars($message) ?></p>

<form method="post">
    Name: <input type="text" name="name"
                 value="<?= htmlspecialchars($product['Product_Name']) ?>" required><br><br>

    Brand: <input type="text" name="brand"
                  value="<?= htmlspecialchars($product['Brand']) ?>" required><br><br>

    Price: <input type="number" step="0.01" name="price"
                  value="<?= $product['Price'] ?>" required><br><br>

    Stock: <input type="number" name="stock"
                  value="<?= $product['Stock_Quantity'] ?>" required><br><br>

    Description:<br>
    <textarea name="description" rows="4" cols="40"><?= htmlspecialchars($product['Description'] ?? '') ?></textarea><br><br>

    Status:
    <select name="status">
        <?php foreach (['Available', 'Out of Stock', 'Discontinued'] as $s): ?>
            <option value="<?= $s ?>" <?= $product['Availability_Status'] === $s ? 'selected' : '' ?>>
                <?= $s ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    Category:
    <select name="category_id" required>
        <?php while ($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['Category_ID'] ?>"
                <?= $product['Category_ID'] == $c['Category_ID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['Category_Name']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    Supplier:
    <select name="supplier_id" required>
        <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
            <option value="<?= $s['Supplier_ID'] ?>"
                <?= $product['Supplier_ID'] == $s['Supplier_ID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['Company_Name']) ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit">Save</button>
</form>
</body>
</html>