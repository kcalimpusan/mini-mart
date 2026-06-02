<?php
include '../includes/db.php';
header('Content-Type: application/json');

$id = $_POST['id'];

mysqli_query($conn, "DELETE FROM suppliers WHERE SupplierID='$id'");

echo json_encode([
    "message"=>"Supplier deleted successfully"
]);
?>