<?php
include '../includes/db.php';

$shipper = mysqli_real_escape_string(
    $conn,
    $_POST['ShipperName']
);

$phone = mysqli_real_escape_string(
    $conn,
    $_POST['Phone']
);

$query = "
INSERT INTO shippers
(
    ShipperName,
    Phone
)
VALUES
(
    '$shipper',
    '$phone'
)
";

if(mysqli_query($conn,$query))
{
    echo json_encode([
        "status"=>"success",
        "message"=>"Shipper added successfully"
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