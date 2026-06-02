<?php
include '../includes/db.php';

$id = $_POST['id'];

$query = "DELETE FROM orders WHERE OrderID='$id'";

$result = mysqli_query($conn, $query);

if($result){
    echo json_encode([
        "status" => "success",
        "message" => "Order deleted successfully"
    ]);
}else{
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>