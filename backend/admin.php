<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/sidebar.php';
require_once __DIR__ . '/navbar.php';
?>

<div class="main">

<!-- PAGE CONTENT START -->

<div class="card">
    <h2>Dashboard Content</h2>
    <p>This is your page content.</p>
</div>

<!-- PAGE CONTENT END -->

</div>

<?php require_once __DIR__ . '/footer.php'; ?>