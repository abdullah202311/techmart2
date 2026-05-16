<?php
// sidebar.php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: #111827;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 20px;
    box-sizing: border-box;
}

.sidebar h2 {
    margin: 0 0 20px 0;
    font-size: 18px;
    color: #fff;
}

/* MENU ITEMS */
.sidebar a {
    display: block;
    padding: 12px 14px;
    margin-bottom: 10px;
    text-decoration: none;
    color: white;
    background: #1f2937;
    border-radius: 8px;
    transition: 0.2s;
}

.sidebar a:hover {
    background: #2563eb;
}

/* ACTIVE (optional later) */
.sidebar a.active {
    background: #2563eb;
}

/* MAIN CONTENT AREA */
.main {
      margin-left: 250px;
    padding: 20px;
    padding-bottom: 80px; /* IMPORTANT for footer spacing */
    min-height: calc(100vh - 60px);
}
</style>

<div class="sidebar">
    <h2>⚙ Admin Panel</h2>

    <a href="/backend/products.php">📦 Products</a>
<a href="/backend/brands.php">🏷 Brands</a>
<a href="/backend/categories.php">📂 Categories</a>
<a href="/backend/subcategories.php">🗂 Sub Categories</a>
<a href="/backend/orders.php">🧾 Orders</a>
<a href="/backend/sales.php">📊 Sales</a>
<a href="/backend/expenses.php">💰 Expenses</a>

    <hr style="border:1px solid #374151; margin:15px 0;">

    <form method="POST" action="login.php">
        <button style="
            width:100%;
            padding:10px;
            background:#dc2626;
            border:none;
            color:white;
            border-radius:8px;
            cursor:pointer;
        ">
            Logout
        </button>
    </form>
</div>