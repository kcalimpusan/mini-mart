<?php
include '../includes/db.php';
header('Content-Type: application/json');

$product = $_POST['ProductName'];
$supplier = $_POST['SupplierID'];
$category = $_POST['CategoryID'];
$price = $_POST['Price'];
$stock = $_POST['Stock'];

$query = "INSERT INTO products (ProductName, SupplierID, CategoryID, Price, Stock)
VALUES ('$product', '$supplier', '$category', '$price', '$stock')";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        "status" => "success",
        "message" => "Product added successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>