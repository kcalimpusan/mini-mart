<?php
include '../includes/db.php';

$OrderID   = $_POST['OrderID'];
$ProductID = $_POST['ProductID'];
$Quantity  = $_POST['Quantity'];
$UnitPrice = $_POST['UnitPrice'];

$query = mysqli_query($conn,"
    INSERT INTO orderdetails
    (OrderID, ProductID, Quantity, UnitPrice)
    VALUES
    ('$OrderID','$ProductID','$Quantity','$UnitPrice')
");

if($query){

    echo json_encode([
        "success"=>true,
        "message"=>"Order Detail added successfully"
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>mysqli_error($conn)
    ]);

}
?>