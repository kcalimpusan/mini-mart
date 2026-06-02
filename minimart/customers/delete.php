<?php
include '../includes/db.php';

$id = $_POST['id'];

$query = mysqli_query($conn, "DELETE FROM customers WHERE CustomerID='$id'");

if ($query) {
    echo json_encode([
        "status" => "success",
        "message" => "Customer deleted successfully!"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to delete customer!"
    ]);
}
?>