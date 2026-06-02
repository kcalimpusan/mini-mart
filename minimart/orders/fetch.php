<?php
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM orders
        WHERE OrderID='$id'
    ");

    echo json_encode(
        mysqli_fetch_assoc($query)
    );

}else{

    $data = [];

    $query = mysqli_query($conn,"
        SELECT *
        FROM orders
        ORDER BY OrderID DESC
    ");

    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode([
        "data"=>$data
    ]);

}
?>