<?php
include '../includes/db.php';
header('Content-Type: application/json');

$id = $_POST['ProductID'];

$product = $_POST['ProductName'];
$supplier = $_POST['SupplierID'];
$category = $_POST['CategoryID'];
$price = $_POST['Price'];
$stock = $_POST['Stock'];

$query = "UPDATE products SET
ProductName='$product',
SupplierID='$supplier',
CategoryID='$category',
Price='$price',
Stock='$stock'
WHERE ProductID=$id";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        "status" => "success",
        "message" => "Product updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>