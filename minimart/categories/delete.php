<?php
include '../includes/db.php';

$id = $_POST['id'];

$query = "DELETE FROM categories WHERE CategoryID=$id";

$run = mysqli_query($conn, $query);

if($run){
    echo json_encode([
        "status" => "success",
        "message" => "Category deleted successfully"
    ]);
}else{
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>