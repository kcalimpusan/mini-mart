<?php
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM orderdetails
        WHERE OrderDetailID='$id'
    ");

    echo json_encode(
        mysqli_fetch_assoc($query)
    );

}else{

    $data = [];

    $query = mysqli_query($conn,"
        SELECT *
        FROM orderdetails
        ORDER BY OrderDetailID DESC
    ");

    while($row=mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    echo json_encode([
        "data"=>$data
    ]);
}
?>