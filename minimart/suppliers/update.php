<?php
include '../includes/db.php';
header('Content-Type: application/json');

$id = $_POST['SupplierID'];
$name = $_POST['SupplierName'];
$contact = $_POST['ContactName'];
$address = $_POST['Address'];
$barangay = $_POST['Barangay'];
$city = $_POST['City'];
$phone = $_POST['Phone'];

mysqli_query($conn, "UPDATE suppliers SET
SupplierName='$name',
ContactName='$contact',
Address='$address',
Barangay='$barangay',
City='$city',
Phone='$phone'
WHERE SupplierID='$id'");

echo json_encode([
    "message"=>"Supplier updated successfully"
]);
?>