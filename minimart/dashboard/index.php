<?php
include '../includes/db.php';

$customers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM customers"));
$products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$orderdetails = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orderdetails"));

$lowStock = mysqli_query($conn, "SELECT * FROM products WHERE Stock <= 5");
$inventory = mysqli_query($conn, "SELECT * FROM products ORDER BY ProductID DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mini-Mart Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* GLOBAL */
body{
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #eafff6, #d1fae5);
    margin: 0;
    padding: 0;
}

/* WRAPPER */
.wrapper{
    display: flex;
}

/* MAIN CONTENT */
.main-content{
    flex: 1;
    margin-left: 240px;
    padding: 20px;
}

/* HERO (MINT GREEN) */
.hero{
    background: linear-gradient(135deg, #34d399, #10b981);
    color: white;
    padding: 20px;
    border-radius: 14px;
    margin-bottom: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}

/* KPI */
.kpi{
    background: white;
    border-radius: 14px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    border-left: 5px solid #34d399;
}

/* BOX */
.box{
    background: white;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
    padding: 15px;
}

/* NOTIFICATION */
.notif{
    background: #ecfdf5;
    border-left: 5px solid #10b981;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* STATUS */
.low{
    color:#dc2626;
    font-weight:bold;
}

.good{
    color:#059669;
    font-weight:bold;
}

/* TABLE HEADER */
table thead{
    background:#d1fae5;
}

</style>

</head>

<body>

<div class="wrapper">

<?php include '../includes/navbar.php'; ?>

<div class="main-content">

    <!-- HERO -->
    <div class="hero">
        <h3>🌿 Mini-Mart Dashboard</h3>
        <p class="mb-0">Inventory Monitoring System (Mint Green Theme)</p>
    </div>

    <!-- KPI -->
    <div class="row g-3 mb-3">

        <div class="col-md-3 col-6">
            <div class="kpi">Customers<br><b><?= $customers ?></b></div>
        </div>

        <div class="col-md-3 col-6">
            <div class="kpi">Products<br><b><?= $products ?></b></div>
        </div>

        <div class="col-md-3 col-6">
            <div class="kpi">Orders<br><b><?= $orders ?></b></div>
        </div>

        <div class="col-md-3 col-6">
            <div class="kpi">Order Details<br><b><?= $orderdetails ?></b></div>
        </div>

    </div>

    <!-- MAIN GRID -->
    <div class="row g-3">

        <!-- LEFT: INVENTORY -->
        <div class="col-md-8">

            <div class="box">

                <h5 class="mb-3">📦 Product Inventory</h5>

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while($row = mysqli_fetch_assoc($inventory)) { ?>

                        <tr>
                            <td><?= $row['ProductName'] ?></td>
                            <td>₱<?= $row['Price'] ?></td>
                            <td><?= $row['Stock'] ?></td>
                            <td>
                                <?php if($row['Stock'] <= 5){ ?>
                                    <span class="low">Low Stock</span>
                                <?php } else { ?>
                                    <span class="good">Good</span>
                                <?php } ?>
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RIGHT: NOTIFICATIONS -->
        <div class="col-md-4">

            <div class="box">

                <h5 class="mb-3">🔔 Notifications</h5>

                <?php while($row = mysqli_fetch_assoc($lowStock)) { ?>
                    <div class="notif">
                        ⚠ <?= $row['ProductName'] ?> (<?= $row['Stock'] ?> left)
                    </div>
                <?php } ?>

            </div>

        </div>

    </div>

</div>

</div>

</body>
</html>