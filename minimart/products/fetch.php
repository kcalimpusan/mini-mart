<?php
include '../includes/db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

header('Content-Type: application/json');

if ($id) {
    $query = mysqli_query($conn, "SELECT * FROM products WHERE ProductID = $id");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    echo json_encode($data);
} else {
    $query = mysqli_query($conn, "SELECT * FROM products ORDER BY ProductID DESC");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);

    echo json_encode([
        "data" => $data
    ]);
}
?>