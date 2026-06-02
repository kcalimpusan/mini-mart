<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employees Management</title>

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
        <h3>👨‍💼 Employees Management</h3>
    </div>

    <div class="card-box">

        <button class="add-btn mb-3" id="addBtn">
            + Add Employee
        </button>

        <table id="employeeTable" class="table table-bordered">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Position</th>
                    <th>Contact Number</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade" id="employeeModal">

<div class="modal-dialog">

<form id="employeeForm" class="modal-content">

<div class="modal-header">
    <h5>Employee Form</h5>
</div>

<div class="modal-body">

    <input type="hidden" name="EmployeeID" id="EmployeeID">

    <input class="form-control mb-2" name="FirstName" placeholder="First Name" required>

    <input class="form-control mb-2" name="LastName" placeholder="Last Name" required>

    <input class="form-control mb-2" name="Position" placeholder="Position">

    <input class="form-control mb-2" name="ContactNumber" placeholder="Contact Number">

</div>

<div class="modal-footer">

<button class="btn btn-success">Save</button>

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

let modal = new bootstrap.Modal(document.getElementById('employeeModal'));

let table = $('#employeeTable').DataTable({

    ajax:'fetch.php',

    columns:[
        {data:'EmployeeID'},
        {data:'FirstName'},
        {data:'LastName'},
        {data:'Position'},
        {data:'ContactNumber'},
        {
            data:null,
            render:function(d){
                return `
                    <button class="editBtn"
                            data-id="${d.EmployeeID}">
                            Edit
                    </button>

                    <button class="deleteBtn"
                            data-id="${d.EmployeeID}">
                            Delete
                    </button>
                `;
            }
        }
    ]

});

/* ADD */

$('#addBtn').click(function(){

    $('#employeeForm')[0].reset();

    $('#EmployeeID').val('');

    modal.show();

});

/* INSERT + UPDATE */

$('#employeeForm').submit(function(e){

    e.preventDefault();

    let url = $('#EmployeeID').val()
        ? 'update.php'
        : 'insert.php';

    $.post(url, $(this).serialize(), function(res){

        modal.hide();

        table.ajax.reload();

        Swal.fire(
            'Success',
            res.message,
            'success'
        );

    },'json');

});

/* EDIT */

$(document).on('click','.editBtn',function(){

    let id = $(this).data('id');

    $.get('fetch.php',{id:id},function(res){

        let d = res[0];

        $('#EmployeeID').val(d.EmployeeID);
        $('[name="FirstName"]').val(d.FirstName);
        $('[name="LastName"]').val(d.LastName);
        $('[name="Position"]').val(d.Position);
        $('[name="ContactNumber"]').val(d.ContactNumber);

        modal.show();

    },'json');

});

/* DELETE */

$(document).on('click','.deleteBtn',function(){

    let id = $(this).data('id');

    Swal.fire({
        title:'Delete employee?',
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