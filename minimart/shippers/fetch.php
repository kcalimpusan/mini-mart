<?php
include '../includes/db.php';

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM shippers WHERE ShipperID='$id'"
    );

    $data = [];

    while($row = mysqli_fetch_assoc($query))
    {
        $data[] = $row;
    }

    echo json_encode($data);
}
else
{
    $query = mysqli_query(
        $conn,
        "SELECT * FROM shippers ORDER BY ShipperID DESC"
    );

    $data = [];

    while($row = mysqli_fetch_assoc($query))
    {
        $data[] = $row;
    }

    echo json_encode([
        "data" => $data
    ]);
}
?>