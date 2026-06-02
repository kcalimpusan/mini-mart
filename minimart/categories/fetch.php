<?php
include '../includes/db.php';

/* IF EDIT REQUEST */
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $result = mysqli_query($conn, "SELECT * FROM categories WHERE CategoryID=$id");

    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

/* DEFAULT (DATA TABLE LOAD) */
$result = mysqli_query($conn, "SELECT * FROM categories");

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode([
    "data" => $data
]);
?>