<nav style="
    background:#111827;
    padding:16px 24px;
    border-radius:16px;
    margin-bottom:24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    flex-wrap:wrap;
">

    <h1 style="color:white; margin:0;">Techmart Admin Dashboard</h1>

    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

        <a href="admin.php"
           style="
           text-decoration:none;
           padding:10px 15px;
           background:#2563eb;
           color:white;
           border-radius:8px;
           font-weight:bold;
           ">
            Products
        </a>

        <a href="orders.php"
           style="
           text-decoration:none;
           padding:10px 15px;
           background:#2563eb;
           color:white;
           border-radius:8px;
           font-weight:bold;
           ">
            Orders
        </a>

        <a href="sales.php"
           style="
           text-decoration:none;
           padding:10px 15px;
           background:#2563eb;
           color:white;
           border-radius:8px;
           font-weight:bold;
           ">
            Sales
        </a>

        <a href="expenses.php"
           style="
           text-decoration:none;
           padding:10px 15px;
           background:#2563eb;
           color:white;
           border-radius:8px;
           font-weight:bold;
           ">
            Expenses
        </a>

        <form method="POST" action="admin.php" style="margin:0;">
            <input type="hidden" name="action" value="logout" />

            <button type="submit"
                    style="
                    border:none;
                    padding:10px 15px;
                    background:#dc2626;
                    color:white;
                    border-radius:8px;
                    font-weight:bold;
                    cursor:pointer;
                    ">
                Logout
            </button>
        </form>

    </div>

</nav>