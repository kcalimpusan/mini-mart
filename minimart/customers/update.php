<?php
include '../includes/db.php';

$id = $_POST['CustomerID'];

$FullName = $_POST['FullName'];
$ContactNumber = $_POST['ContactNumber'];
$Address = $_POST['Address'];
$Barangay = $_POST['Barangay'];
$City = $_POST['City'];

$q = mysqli_query($conn,"
UPDATE customers SET
FullName='$FullName',
ContactNumber='$ContactNumber',
Address='$Address',
Barangay='$Barangay',
City='$City'
WHERE CustomerID='$id'
");

echo json_encode(["message"=>"Customer updated successfully"]);
?>