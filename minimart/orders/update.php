<?php
include '../includes/db.php';

$OrderID    = $_POST['OrderID'];
$CustomerID = $_POST['CustomerID'];
$EmployeeID = $_POST['EmployeeID'];
$ShipperID  = $_POST['ShipperID'];
$OrderDate  = $_POST['OrderDate'];

$query = "UPDATE orders SET
CustomerID='$CustomerID',
EmployeeID='$EmployeeID',
ShipperID='$ShipperID',
OrderDate='$OrderDate'
WHERE OrderID='$OrderID'";

$result = mysqli_query($conn,$query);

echo json_encode([
    "success"=>$result,
    "message"=>$result
        ? "Order updated successfully"
        : mysqli_error($conn)
]);
?>