<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Orders Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    font-family:Poppins;
    background:#eafff6;
    display:flex;
}

.sidebar{
    width:240px;
    height:100vh;
    background:#c9f7e8;
    position:fixed;
    left:0;
    top:0;
    padding:20px;
}

.main-content{
    margin-left:240px;
    width:100%;
    padding:30px;
    background:linear-gradient(135deg,#eafff6,#d2fff0);
    min-height:100vh;
}

.top{
    background:linear-gradient(135deg,#34d399,#10b981);
    color:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}

.card-box{
    background:white;
    padding:20px;
    border-radius:15px;
}

.add-btn{
    background:#10b981;
    border:none;
    color:white;
    padding:8px 15px;
    border-radius:8px;
}

.editBtn{
    background:#d1fae5;
    border:none;
    padding:5px 10px;
    border-radius:8px;
}

.deleteBtn{
    background:#f87171;
    border:none;
    color:white;
    padding:5px 10px;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="sidebar">
    <?php include '../includes/navbar.php'; ?>
</div>

<div class="main-content">

    <div class="top">
        <h3>📦 Orders Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">
            + Add Order
        </button>

        <table id="orderTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Employee</th>
                    <th>Shipper</th>
                    <th>Order Date</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade" id="orderModal">

<div class="modal-dialog">

<form id="orderForm" class="modal-content">

<div class="modal-header">
    <h5>Order Form</h5>
</div>

<div class="modal-body">

    <input type="hidden"
           name="OrderID"
           id="OrderID">

    <label>Customer</label>

    <select name="CustomerID"
            class="form-control mb-2"
            required>

        <?php
        $customers = mysqli_query($conn,"SELECT * FROM customers");

        while($c = mysqli_fetch_assoc($customers)){
        ?>

        <option value="<?= $c['CustomerID']; ?>">
            <?= $c['FullName']; ?>
        </option>

        <?php } ?>

    </select>

    <label>Employee</label>

    <select name="EmployeeID"
            class="form-control mb-2"
            required>

        <?php
        $employees = mysqli_query($conn,"SELECT * FROM employees");

        while($e = mysqli_fetch_assoc($employees)){
        ?>

        <option value="<?= $e['EmployeeID']; ?>">
            <?= $e['FirstName']." ".$e['LastName']; ?>
        </option>

        <?php } ?>

    </select>

    <label>Shipper</label>

    <select name="ShipperID"
            class="form-control mb-2"
            required>

        <?php
        $shippers = mysqli_query($conn,"SELECT * FROM shippers");

        while($s = mysqli_fetch_assoc($shippers)){
        ?>

        <option value="<?= $s['ShipperID']; ?>">
            <?= $s['ShipperName']; ?>
        </option>

        <?php } ?>

    </select>

    <label>Order Date</label>

    <input type="datetime-local"
           name="OrderDate"
           class="form-control"
           required>

</div>

<div class="modal-footer">

    <button class="btn btn-success">
        Save
    </button>

    <button type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
        Close
    </button>

</div>

</form>

</div>

</div>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let modal = new bootstrap.Modal(
    document.getElementById('orderModal')
);


let table = $('#orderTable').DataTable({
    ajax: 'fetch.php',

    columns: [
        { data: 'OrderID' },
        { data: 'CustomerID' },
        { data: 'EmployeeID' },
        { data: 'ShipperID' },
        { data: 'OrderDate' },

        {
            data: null,
            render: function (d) {
                return `
                    <button class="editBtn" data-id="${d.OrderID}">Edit</button>
                    <button class="deleteBtn" data-id="${d.OrderID}">Delete</button>
                `;
            }
        }
    ]
});
/* ADD */

$('#addBtn').click(function(){

    $('#orderForm')[0].reset();

    $('#OrderID').val('');

    modal.show();

});



/* EDIT */

$(document).on('click','.editBtn',function(){

    let id = $(this).data('id');

    $.ajax({
        url:'fetch.php',
        type:'GET',
        data:{id:id},
        dataType:'json',

        success:function(res){

            console.log(res);

            $('#OrderID').val(res.OrderID);

            $('[name="CustomerID"]').val(res.CustomerID);
            $('[name="EmployeeID"]').val(res.EmployeeID);
            $('[name="ShipperID"]').val(res.ShipperID);

            $('[name="OrderDate"]').val(
                res.OrderDate.replace(' ','T')
            );

            modal.show();
        }
    });

});


/* SAVE (INSERT + UPDATE) */

$('#orderForm').submit(function(e){

    e.preventDefault();

    let url = $('#OrderID').val() != ''
        ? 'update.php'
        : 'insert.php';

    $.ajax({

        url:url,
        type:'POST',
        data:$(this).serialize(),
        dataType:'json',

        success:function(res){

            console.log(res);

            if(res.success){

                Swal.fire({
                    icon:'success',
                    title:'Success',
                    text:res.message
                });

                modal.hide();

                table.ajax.reload();

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:res.message
                });

            }

        },

        error:function(xhr){

            console.log(xhr.responseText);

            Swal.fire({
                icon:'error',
                title:'PHP Error',
                text:'Check console (F12)'
            });

        }

    });

});



/* DELETE */

$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete Order?',
        icon:'warning',
        showCancelButton:true
    }).then((r)=>{

        if(r.isConfirmed){

            $.post('delete.php',
            {id:id},
            function(res){

                Swal.fire(
                    'Deleted',
                    res.message,
                    'success'
                );

                table.ajax.reload();

            },'json');

        }

    });

});

</script>

</body>
</html>