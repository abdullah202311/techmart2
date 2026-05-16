<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>

<style>
.topbar {
    height: 60px;
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    margin-left: 250px; /* aligns with sidebar */
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    box-sizing: border-box;
    position: sticky;
    top: 0;
    z-index: 10;
}

.topbar h1 {
    font-size: 18px;
    margin: 0;
    color: #111827;
}

.topbar .right {
    display: flex;
    gap: 10px;
    align-items: center;
}

.topbar button {
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    background: #dc2626;
    color: white;
}
</style>

<div class="topbar">
    <h1>Techmart Admin Dashboard</h1>

    <div class="right">
        <span style="color:#6b7280;">Admin</span>

        <form method="POST" action="login.php" style="margin:0;">
            <button type="submit" name="logout" value="1">
                Logout
            </button>
        </form>
    </div>
</div>