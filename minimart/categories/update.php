<?php
include '../includes/db.php';

$id = $_POST['CategoryID'];
$name = $_POST['CategoryName'];
$desc = $_POST['Description'];

$query = "UPDATE categories SET 
CategoryName='$name',
Description='$desc'
WHERE CategoryID=$id";

$run = mysqli_query($conn, $query);

if($run){
    echo json_encode([
        "status" => "success",
        "message" => "Category updated successfully"
    ]);
}else{
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>