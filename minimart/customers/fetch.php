<?php
include '../includes/db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $q = mysqli_query($conn,"SELECT * FROM customers WHERE CustomerID='$id'");

    $data = [];

    while($row = mysqli_fetch_assoc($q)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

$q = mysqli_query($conn,"SELECT * FROM customers");

$data = [];

while($row = mysqli_fetch_assoc($q)){
    $data[] = $row;
}

echo json_encode(["data"=>$data]);
?>