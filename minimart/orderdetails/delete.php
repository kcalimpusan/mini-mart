<?php
include '../includes/db.php';

$id = $_POST['id'];

$query = mysqli_query($conn,"
    DELETE FROM orderdetails
    WHERE OrderDetailID='$id'
");

if($query){

    echo json_encode([
        "success"=>true,
        "message"=>"Order Detail deleted successfully"
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>mysqli_error($conn)
    ]);

}
?>