<?php
$products = json_decode(file_get_contents("data/products.json"), true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Basketball Stock System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>🏀 Basketball Stock Management</h1>

<a href="add.php" class="btn">Add Product</a>

<table>
    <tr>
        <th>Name</th>
        <th>Quantity</th>
        <th>Price ($)</th>
        <th>Action</th>
    </tr>

    <?php foreach ($products as $index => $product): ?>
    <tr>
        <td><?= $product['name'] ?></td>
        <td><?= $product['quantity'] ?></td>
        <td><?= $product['price'] ?></td>
        <td>
            <a href="delete.php?id=<?= $index ?>" class="delete">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
