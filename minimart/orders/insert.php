<?php
include '../includes/db.php';

$CustomerID = $_POST['CustomerID'];
$EmployeeID = $_POST['EmployeeID'];
$ShipperID  = $_POST['ShipperID'];
$OrderDate  = $_POST['OrderDate'];

$query = mysqli_query($conn,"
INSERT INTO orders
(CustomerID, EmployeeID, ShipperID, OrderDate)
VALUES
('$CustomerID','$EmployeeID','$ShipperID','$OrderDate')
");

if($query){

    echo json_encode([
        "success"=>true,
        "message"=>"Order added successfully"
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>mysqli_error($conn)
    ]);

}
?>