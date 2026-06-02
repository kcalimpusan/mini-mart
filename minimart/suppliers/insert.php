<?php
include '../includes/db.php';
header('Content-Type: application/json');

$name = $_POST['SupplierName'];
$contact = $_POST['ContactName'];
$address = $_POST['Address'];
$barangay = $_POST['Barangay'];
$city = $_POST['City'];
$phone = $_POST['Phone'];

mysqli_query($conn, "INSERT INTO suppliers
(SupplierName,ContactName,Address,Barangay,City,Phone)
VALUES
('$name','$contact','$address','$barangay','$city','$phone')");

echo json_encode([
    "message"=>"Supplier added successfully"
]);
?>