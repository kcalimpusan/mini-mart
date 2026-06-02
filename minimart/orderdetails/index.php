<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Details Management</title>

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
        <h3>📦 Order Details Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">
            + Add Order Detail
        </button>

        <table id="orderDetailTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Order ID</th>
                    <th>Product ID</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade" id="orderDetailModal">

<div class="modal-dialog">

<form id="orderDetailForm" class="modal-content">

<div class="modal-header">
    <h5>Order Detail Form</h5>
</div>

<div class="modal-body">

    <input type="hidden"
           name="OrderDetailID"
           id="OrderDetailID">

    <label>Order ID</label>
    <input type="number"
           name="OrderID"
           class="form-control mb-2"
           required>

    <label>Product ID</label>
    <input type="number"
           name="ProductID"
           class="form-control mb-2"
           required>

    <label>Quantity</label>
    <input type="number"
           name="Quantity"
           class="form-control mb-2"
           required>

    <label>Unit Price</label>
    <input type="number"
           step="0.01"
           name="UnitPrice"
           class="form-control mb-2"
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
    document.getElementById('orderDetailModal')
);

let table = $('#orderDetailTable').DataTable({

    ajax:'fetch.php',

    columns:[

        {data:'OrderDetailID'},
        {data:'OrderID'},
        {data:'ProductID'},
        {data:'Quantity'},
        {data:'UnitPrice'},

        {
            data:null,
            render:function(d){

                return `
                    <button class="editBtn"
                        data-id="${d.OrderDetailID}">
                        Edit
                    </button>

                    <button class="deleteBtn"
                        data-id="${d.OrderDetailID}">
                        Delete
                    </button>
                `;
            }
        }

    ]

});

/* ADD */

$('#addBtn').click(function(){

    $('#orderDetailForm')[0].reset();

    $('#OrderDetailID').val('');

    modal.show();

});

/* SAVE */

$('#orderDetailForm').submit(function(e){

    e.preventDefault();

    let url = $('#OrderDetailID').val()
        ? 'update.php'
        : 'insert.php';

    $.ajax({

        url:url,
        type:'POST',
        data:$(this).serialize(),
        dataType:'json',

        success:function(res){

            if(res.success){

                Swal.fire(
                    'Success',
                    res.message,
                    'success'
                );

                modal.hide();

                table.ajax.reload();

            }else{

                Swal.fire(
                    'Error',
                    res.message,
                    'error'
                );

            }

        }

    });

});

/* EDIT */

$(document).on('click','.editBtn',function(){

    let id = $(this).data('id');

    $.get('fetch.php',{id:id},function(res){

        $('#OrderDetailID').val(res.OrderDetailID);

        $('[name="OrderID"]').val(res.OrderID);
        $('[name="ProductID"]').val(res.ProductID);
        $('[name="Quantity"]').val(res.Quantity);
        $('[name="UnitPrice"]').val(res.UnitPrice);

        modal.show();

    },'json');

});

/* DELETE */

$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete Order Detail?',
        icon:'warning',
        showCancelButton:true
    }).then((r)=>{

        if(r.isConfirmed){

            $.post('delete.php',{id:id},function(res){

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