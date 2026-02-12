<?php
include "config.php";

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$search%'");
} else {
    $result = $conn->query("SELECT * FROM products");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Basketball Stock System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-4">
    <h1 class="text-warning">🏀 Basketball Stock Dashboard</h1>

    <form class="d-flex my-3">
        <input class="form-control me-2" type="search" name="search" placeholder="Search product">
        <button class="btn btn-warning">Search</button>
    </form>

    <a href="add.php" class="btn btn-success mb-3">Add Product</a>

    <table class="table table-dark table-striped">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td>
                <?php if ($row['quantity'] < 10): ?>
                    <span class="badge bg-danger">Low Stock</span>
                <?php else: ?>
                    <span class="badge bg-success">Available</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>
