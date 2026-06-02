<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customers Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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
.editBtn{background:#d1fae5;border:none;padding:5px 10px;}
.deleteBtn{background:#f87171;border:none;color:white;padding:5px 10px;}
</style>

</head>

<body>

<div class="sidebar">
    <?php include '../includes/navbar.php'; ?>
</div>

<div class="main-content">

    <div class="top">
        <h3>👥 Customers Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">+ Add Customer</button>

        <table id="customerTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Barangay</th>
                    <th>City</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="customerModal">
<div class="modal-dialog">
<form id="customerForm" class="modal-content">

<div class="modal-header">
<h5>Customer Form</h5>
</div>

<div class="modal-body">

<input type="hidden" name="CustomerID" id="CustomerID">

<input class="form-control mb-2" name="FullName" placeholder="Full Name">
<input class="form-control mb-2" name="ContactNumber" placeholder="Contact Number">
<input class="form-control mb-2" name="Address" placeholder="Address">
<input class="form-control mb-2" name="Barangay" placeholder="Barangay">
<input class="form-control mb-2" name="City" placeholder="City">

</div>

<div class="modal-footer">
<button class="btn btn-success">Save</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>

</form>
</div>
</div>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let modal = new bootstrap.Modal(document.getElementById('customerModal'));

let table = $('#customerTable').DataTable({
    ajax:'fetch.php',
    columns:[
        {data:'CustomerID'},
        {data:'FullName'},
        {data:'ContactNumber'},
        {data:'Address'},
        {data:'Barangay'},
        {data:'City'},
        {
            data:null,
            render:function(d){
                return `
                    <button class="editBtn" data-id="${d.CustomerID}">Edit</button>
                    <button class="deleteBtn" data-id="${d.CustomerID}">Delete</button>
                `;
            }
        }
    ]
});

/* ADD */
$('#addBtn').click(function(){
    $('#customerForm')[0].reset();
    $('#CustomerID').val('');
    modal.show();
});

/* SAVE (INSERT / UPDATE) */
$('#customerForm').submit(function(e){
    e.preventDefault();

    let url = $('#CustomerID').val() ? 'update.php' : 'insert.php';

    $.post(url, $(this).serialize(), function(res){
        modal.hide();
        table.ajax.reload();

        Swal.fire('Success', res.message, 'success');
    },'json');
});

/* EDIT */
$(document).on('click','.editBtn',function(){

    let id = $(this).data('id');

    $.get('fetch.php',{id:id},function(res){

        let d = res[0];

        $('#CustomerID').val(d.CustomerID);
        $('[name="FullName"]').val(d.FullName);
        $('[name="ContactNumber"]').val(d.ContactNumber);
        $('[name="Address"]').val(d.Address);
        $('[name="Barangay"]').val(d.Barangay);
        $('[name="City"]').val(d.City);

        modal.show();

    },'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete customer?',
        icon:'warning',
        showCancelButton:true,
        confirmButtonText:'Yes delete'
    }).then((r)=>{

        if(r.isConfirmed){

            $.post('delete.php',{id:id},function(res){

                Swal.fire('Deleted',res.message,'success');
                table.ajax.reload();

            },'json');

        }

    });

});

</script>

</body>
</html>