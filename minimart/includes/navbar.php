<!-- SIDEBAR -->
<div class="sidebar">

    <h4 class="logo">Mini-Mart</h4>

    <a href="/minimart/dashboard/index.php">Dashboard</a>
    <a href="/minimart/customers/index.php">Customers</a>
    <a href="/minimart/suppliers/index.php">Suppliers</a>
    <a href="/minimart/categories/index.php">Categories</a>
    <a href="/minimart/products/index.php">Products</a>
    <a href="/minimart/employees/index.php">Employees</a>
    <a href="/minimart/shippers/index.php">Shippers</a>
    <a href="/minimart/orders/index.php">Orders</a>
    <a href="/minimart/orderdetails/index.php">Order Details</a>

</div>

<style>

body{
    margin:0;
    font-family: 'Poppins', sans-serif;
}

/* ================= SIDEBAR (MINT GREEN THEME) ================= */
.sidebar{
    position: fixed;
    top: 0;
    left: 0;
    width: 240px;
    height: 100vh;

    /* MINT GREEN GRADIENT */
    background: linear-gradient(180deg, #a7f3d0, #34d399);

    padding: 20px;
    overflow-y: auto;

    box-shadow: 2px 0 10px rgba(0,0,0,0.08);
}

/* LOGO */
.sidebar .logo{
    color: #064e3b;
    font-weight: 800;
    text-align: center;
    margin-bottom: 25px;
}

/* LINKS */
.sidebar a{
    display: block;
    color: #064e3b;
    text-decoration: none;
    padding: 12px 14px;
    margin-bottom: 8px;
    border-radius: 10px;
    font-weight: 500;
    transition: 0.3s;
}

/* HOVER EFFECT */
.sidebar a:hover{
    background: rgba(255,255,255,0.5);
    transform: translateX(4px);
}

/* MAIN CONTENT FIX */
.main-content{
    margin-left: 240px;
    padding: 20px;
}

</style>