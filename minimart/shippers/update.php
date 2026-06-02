<?php
include '../includes/db.php';

$id = intval($_POST['ShipperID']);

$shipper = mysqli_real_escape_string(
    $conn,
    $_POST['ShipperName']
);

$phone = mysqli_real_escape_string(
    $conn,
    $_POST['Phone']
);

$query = "
UPDATE shippers
SET
    ShipperName='$shipper',
    Phone='$phone'
WHERE ShipperID='$id'
";

if(mysqli_query($conn,$query))
{
    echo json_encode([
        "status"=>"success",
        "message"=>"Shipper updated successfully"
    ]);
}
else
{
    echo json_encode([
        "status"=>"error",
        "message"=>mysqli_error($conn)
    ]);
}
?>