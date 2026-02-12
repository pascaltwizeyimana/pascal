<?php
$products = json_decode(file_get_contents("data/products.json"), true);

$id = $_GET["id"];

unset($products[$id]);

file_put_contents("data/products.json", json_encode(array_values($products)));

header("Location: index.php");
