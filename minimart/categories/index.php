<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Categories Management</title>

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

.editBtn{background:#d1fae5;border:none;padding:5px 10px;border-radius:8px;}
.deleteBtn{background:#f87171;border:none;color:white;padding:5px 10px;border-radius:8px;}

</style>

</head>

<body>

<div class="sidebar">
    <?php include '../includes/navbar.php'; ?>
</div>

<div class="main-content">

    <div class="top">
        <h3>📦 Categories Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">+ Add Category</button>

        <table id="categoryTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="categoryModal">
<div class="modal-dialog">

<form id="categoryForm" class="modal-content">

<div class="modal-header">
<h5>Category Form</h5>
</div>

<div class="modal-body">

<input type="hidden" name="CategoryID" id="CategoryID">

<input class="form-control mb-2" name="CategoryName" placeholder="Category Name" required>
<input class="form-control mb-2" name="Description" placeholder="Description">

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

let modal = new bootstrap.Modal(document.getElementById('categoryModal'));

let table = $('#categoryTable').DataTable({
    ajax:'fetch.php',
    columns:[
        {data:'CategoryID'},
        {data:'CategoryName'},
        {data:'Description'},
        {
            data:null,
            render:function(d){
                return `
                    <button class="editBtn" data-id="${d.CategoryID}">Edit</button>
                    <button class="deleteBtn" data-id="${d.CategoryID}">Delete</button>
                `;
            }
        }
    ]
});

/* ADD */
$('#addBtn').click(function(){
    $('#categoryForm')[0].reset();
    $('#CategoryID').val('');
    modal.show();
});

/* INSERT / UPDATE */
$('#categoryForm').submit(function(e){
    e.preventDefault();

    let url = $('#CategoryID').val() ? 'update.php' : 'insert.php';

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

        $('#CategoryID').val(d.CategoryID);
        $('[name="CategoryName"]').val(d.CategoryName);
        $('[name="Description"]').val(d.Description);

        modal.show();

    },'json');

});

/* DELETE */
$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete category?',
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