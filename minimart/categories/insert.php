<?php
include '../includes/db.php';

header('Content-Type: application/json'); // 🔥 IMPORTANT FIX

$name = $_POST['CategoryName'];
$desc = $_POST['Description'];

$query = "INSERT INTO categories (CategoryName, Description)
VALUES ('$name', '$desc')";

if(mysqli_query($conn, $query)){
    echo json_encode([
        "status" => "success",
        "message" => "Category added successfully"
    ]);
}else{
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>