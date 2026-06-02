<?php
include '../includes/db.php';
header('Content-Type: application/json');

$id = $_POST['id'];

$query = "DELETE FROM products WHERE ProductID = $id";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        "status" => "success",
        "message" => "Product deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}
?>