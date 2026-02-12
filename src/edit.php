<?php
include "config.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->query("UPDATE products SET
        name='{$_POST['name']}',
        category='{$_POST['category']}',
        quantity='{$_POST['quantity']}',
        price='{$_POST['price']}'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
<h2>Edit Product</h2>

<form method="POST">
    <input class="form-control mb-2" name="name" value="<?= $row['name'] ?>">
    <input class="form-control mb-2" name="category" value="<?= $row['category'] ?>">
    <input class="form-control mb-2" type="number" name="quantity" value="<?= $row['quantity'] ?>">
    <input class="form-control mb-2" type="number" step="0.01" name="price" value="<?= $row['price'] ?>">
    <button class="btn btn-primary">Update</button>
</form>

</div>
</body>
</html>
