<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO products (name, category, quantity, price)
                  VALUES ('$name','$category','$quantity','$price')");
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
<h2>Add Product</h2>

<form method="POST">
    <input class="form-control mb-2" name="name" placeholder="Product Name" required>
    <input class="form-control mb-2" name="category" placeholder="Category" required>
    <input class="form-control mb-2" type="number" name="quantity" placeholder="Quantity" required>
    <input class="form-control mb-2" type="number" step="0.01" name="price" placeholder="Price" required>
    <button class="btn btn-success">Save</button>
</form>

</div>
</body>
</html>
