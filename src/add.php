<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $products = json_decode(file_get_contents("data/products.json"), true);

    $newProduct = [
        "name" => $_POST["name"],
        "quantity" => $_POST["quantity"],
        "price" => $_POST["price"]
    ];

    $products[] = $newProduct;

    file_put_contents("data/products.json", json_encode($products));

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Basketball Product</h1>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <input type="number" name="price" placeholder="Price" required>
    <button type="submit">Add</button>
</form>

<a href="index.php">Back</a>

</body>
</html>
