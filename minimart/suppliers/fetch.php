<?php
include '../includes/db.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM suppliers WHERE SupplierID='$id'");
    $row = mysqli_fetch_assoc($res);

    echo json_encode([$row]);
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM suppliers");

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode(["data"=>$data]);
?>