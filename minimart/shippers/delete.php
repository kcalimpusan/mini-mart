<?php
include '../includes/db.php';

$id = intval($_POST['id']);

$query = "
DELETE FROM shippers
WHERE ShipperID='$id'
";

if(mysqli_query($conn,$query))
{
    echo json_encode([
        "status"=>"success",
        "message"=>"Shipper deleted successfully"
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