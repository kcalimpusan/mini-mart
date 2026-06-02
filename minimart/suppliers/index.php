<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Suppliers Management</title>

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

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:#c9f7e8;
    position:fixed;
    left:0;
    top:0;
    padding:20px;
}

/* MAIN CONTENT (MATCH CUSTOMERS STYLE) */
.main-content{
    margin-left:240px;
    width:100%;
    padding:30px;
    background:linear-gradient(135deg,#eafff6,#d2fff0);
    min-height:100vh;
}

/* TOP HEADER */
.top{
    background:linear-gradient(135deg,#34d399,#10b981);
    color:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}

/* CARD */
.card-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* BUTTON */
.add-btn{
    background:#10b981;
    border:none;
    color:white;
    padding:8px 15px;
    border-radius:8px;
}

/* TABLE */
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

/* MODAL HEADER */
.modal-header{
    background:#10b981;
    color:white;
}

</style>

</head>

<body>

<div class="sidebar">
    <?php include '../includes/navbar.php'; ?>
</div>

<div class="main-content">

    <div class="top">
        <h3>🚚 Suppliers Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">+ Add Supplier</button>

        <table id="supplierTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Barangay</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="supplierModal">
<div class="modal-dialog">

<form id="supplierForm" class="modal-content">

<div class="modal-header">
    <h5>Supplier Form</h5>
</div>

<div class="modal-body">

<input type="hidden" name="SupplierID" id="SupplierID">

<input class="form-control mb-2" name="SupplierName" placeholder="Supplier Name">
<input class="form-control mb-2" name="ContactName" placeholder="Contact Name">
<input class="form-control mb-2" name="Address" placeholder="Address">
<input class="form-control mb-2" name="Barangay" placeholder="Barangay">
<input class="form-control mb-2" name="City" placeholder="City">
<input class="form-control mb-2" name="Phone" placeholder="Phone">

</div>

<div class="modal-footer">
    <button class="btn btn-success" type="submit">Save</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>

</form>

</div>
</div>

<!-- JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let modal = new bootstrap.Modal(document.getElementById('supplierModal'));

let table = $('#supplierTable').DataTable({
    ajax:'fetch.php',
    columns:[
        {data:'SupplierID'},
        {data:'SupplierName'},
        {data:'ContactName'},
        {data:'Address'},
        {data:'Barangay'},
        {data:'City'},
        {data:'Phone'},
        {
            data:null,
            render:function(d){
                return `
                    <button class="editBtn" data-id="${d.SupplierID}">Edit</button>
                    <button class="deleteBtn" data-id="${d.SupplierID}">Delete</button>
                `;
            }
        }
    ]
});

/* ADD */
$('#addBtn').click(function(){
    $('#supplierForm')[0].reset();
    $('#SupplierID').val('');
    modal.show();
});

/* SAVE */
$('#supplierForm').submit(function(e){
    e.preventDefault();

    let url = $('#SupplierID').val() ? 'update.php' : 'insert.php';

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

        $('#SupplierID').val(d.SupplierID);
        $('[name=SupplierName]').val(d.SupplierName);
        $('[name=ContactName]').val(d.ContactName);
        $('[name=Address]').val(d.Address);
        $('[name=Barangay]').val(d.Barangay);
        $('[name=City]').val(d.City);
        $('[name=Phone]').val(d.Phone);

        modal.show();

    },'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete supplier?',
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