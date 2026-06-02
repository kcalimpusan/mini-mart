<?php include 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mini-Mart Database System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="assets/css/style.css" rel="stylesheet">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="main-content">

    <div class="container-fluid">

        <div class="card p-5 mb-4">

            <h1 class="page-title">
                Mini-Mart Database System
            </h1>

            <p class="lead mt-3">
                Welcome to the Mini-Mart Management System.
                Manage customers, suppliers, categories, products,
                employees, shippers, orders, and order details efficiently.
            </p>

            <a href="dashboard/index.php"
               class="btn btn-primary">
                Open Dashboard
            </a>

        </div>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>📦 Products</h3>
                    <p>
                        Manage product information,
                        pricing, and stock inventory.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>🛒 Orders</h3>
                    <p>
                        Create and manage customer
                        orders and transactions.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>👥 Customers</h3>
                    <p>
                        Store customer records and
                        transaction history.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>🚚 Suppliers</h3>
                    <p>
                        Manage supplier information
                        and product sources.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>👨‍💼 Employees</h3>
                    <p>
                        Maintain employee records
                        and assigned tasks.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card p-4 text-center">
                    <h3>📋 Reports</h3>
                    <p>
                        Monitor inventory, sales,
                        and order activities.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>