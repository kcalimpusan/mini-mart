<?php
include '../includes/db.php';

$id = intval($_POST['EmployeeID']);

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
UPDATE employees
SET
    FirstName='$firstname',
    LastName='$lastname',
    Position='$position',
    ContactNumber='$contact'
WHERE EmployeeID='$id'
";

if(mysqli_query($conn,$query))
{
    echo json_encode([
        "status"=>"success",
        "message"=>"Employee updated successfully"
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