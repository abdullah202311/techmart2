<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

/* DB */
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}

/* ADD BRAND */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);

    if (!empty($name)) {

        $stmt = $pdo->prepare("INSERT INTO brands (name) VALUES (?)");
        $stmt->execute([$name]);

        header("Location: brands.php");
        exit;
    }
}

/* FETCH BRANDS */
$brands = $pdo->query("SELECT * FROM brands ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Brands</title>

    <style>
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:Arial;
            background:#f1f5f9;
        }

        .layout{
            display:flex;
            min-height:100vh;
        }

        .main{
            flex:1;
            display:flex;
            flex-direction:column;
        }

        .content{
            padding:25px;
        }

        .card{
            background:#fff;
            border-radius:14px;
            padding:25px;
            margin-bottom:25px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        h2{
            margin-top:0;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            margin-bottom:15px;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            cursor:pointer;
        }

        button:hover{
            background:#1d4ed8;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#eff6ff;
            padding:14px;
            text-align:left;
        }

        td{
            padding:14px;
            border-bottom:1px solid #e5e7eb;
        }

        .layout-inner{
            display:flex;
        }
    </style>
</head>

<body>

<div class="layout">

    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="main">

        <?php require_once __DIR__ . '/navbar.php'; ?>

        <div class="content">

            <!-- ADD BRAND -->
            <div class="card">
                <h2>Add Brand</h2>

                <form method="POST">
                    <input type="text" name="name" placeholder="Brand Name" required>
                    <button type="submit">Save Brand</button>
                </form>
            </div>

            <!-- LIST BRANDS -->
            <div class="card">
                <h2>Brand List</h2>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Brand Name</th>
                    </tr>

                    <?php foreach($brands as $b): ?>
                    <tr>
                        <td><?= $b['id'] ?></td>
                        <td><?= htmlspecialchars($b['name']) ?></td>
                    </tr>
                    <?php endforeach; ?>

                </table>
            </div>

        </div>

        <?php require_once __DIR__ . '/footer.php'; ?>

    </div>

</div>

</body>
</html>