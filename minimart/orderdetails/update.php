<?php
include '../includes/db.php';

$OrderDetailID = $_POST['OrderDetailID'];
$OrderID       = $_POST['OrderID'];
$ProductID     = $_POST['ProductID'];
$Quantity      = $_POST['Quantity'];
$UnitPrice     = $_POST['UnitPrice'];

$query = mysqli_query($conn,"
    UPDATE orderdetails SET

    OrderID='$OrderID',
    ProductID='$ProductID',
    Quantity='$Quantity',
    UnitPrice='$UnitPrice'

    WHERE OrderDetailID='$OrderDetailID'
");

if($query){

    echo json_encode([
        "success"=>true,
        "message"=>"Order Detail updated successfully"
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>mysqli_error($conn)
    ]);

}
?>