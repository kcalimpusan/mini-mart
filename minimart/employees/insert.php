<?php
include '../includes/db.php';

$firstname = mysqli_real_escape_string(
    $conn,
    $_POST['FirstName']
);

$lastname = mysqli_real_escape_string(
    $conn,
    $_POST['LastName']
);

$position = mysqli_real_escape_string(
    $conn,
    $_POST['Position']
);

$contact = mysqli_real_escape_string(
    $conn,
    $_POST['ContactNumber']
);

$query = "
INSERT INTO employees
(
    FirstName,
    LastName,
    Position,
    ContactNumber
)
VALUES
(
    '$firstname',
    '$lastname',
    '$position',
    '$contact'
)
";

if(mysqli_query($conn,$query))
{
    echo json_encode([
        "status"=>"success",
        "message"=>"Employee added successfully"
    ]);
}
else
{
    echo json_encode([
        "status"=>"error",
        "message"=>mysqli_error($conn)
    ]);
}
?>