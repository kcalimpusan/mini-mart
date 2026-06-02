<?php
include '../includes/db.php';

$FullName = $_POST['FullName'];
$ContactNumber = $_POST['ContactNumber'];
$Address = $_POST['Address'];
$Barangay = $_POST['Barangay'];
$City = $_POST['City'];

$q = mysqli_query($conn,"
INSERT INTO customers
(FullName,ContactNumber,Address,Barangay,City)
VALUES
('$FullName','$ContactNumber','$Address','$Barangay','$City')
");

echo json_encode(["message"=>"Customer added successfully"]);
?>