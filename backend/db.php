<?php

require_once __DIR__ . '/config.php';

function isSqliteDatabase(): bool
{
    global $dbType;

    return ($dbType ?? 'mysql') === 'sqlite';
}

function connectDatabase(): PDO
{
    global $dbHost, $dbPort, $dbName, $dbUser, $dbPassword;

    if (isSqliteDatabase()) {
        if (!extension_loaded('pdo_sqlite')) {
            throw new PDOException('SQLite support is not enabled in this PHP build.');
        }

        return new PDO('sqlite:' . __DIR__ . '/techmart.db', null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    if (!extension_loaded('pdo_mysql')) {
        throw new PDOException('MySQL PDO support is not enabled in this PHP build.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $dbHost,
        $dbPort ?? 3306,
        $dbName
    );

    return new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}

function connectMysqliDatabase(): mysqli
{
    global $dbHost, $dbPort, $dbName, $dbUser, $dbPassword;

    if (isSqliteDatabase()) {
        throw new mysqli_sql_exception('SQLite mode is not supported by mysqli.');
    }

    if (!extension_loaded('mysqli')) {
        throw new mysqli_sql_exception('MySQLi support is not enabled in this PHP build.');
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $mysqli = new mysqli($dbHost, $dbUser, $dbPassword, $dbName, (int)($dbPort ?? 3306));
    $mysqli->set_charset('utf8mb4');

    return $mysqli;
}

function tableExists(mysqli $mysqli, string $tableName): bool
{
    $stmt = $mysqli->prepare('
        SELECT 1
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
        LIMIT 1
    ');
    $stmt->bind_param('s', $tableName);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_row();
}

function columnExists(mysqli $mysqli, string $tableName, string $columnName): bool
{
    $stmt = $mysqli->prepare('
        SELECT 1
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?
        LIMIT 1
    ');
    $stmt->bind_param('ss', $tableName, $columnName);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_row();
}

function ensureProductCatalogSchema(mysqli $mysqli): void
{
    if (!columnExists($mysqli, 'products', 'stock_status')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN stock_status VARCHAR(50) NOT NULL DEFAULT 'In Stock'
            AFTER subcategory_slug
        ");
    }

    if (!columnExists($mysqli, 'products', 'warranty_info')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN warranty_info VARCHAR(255) NOT NULL DEFAULT ''
            AFTER stock_status
        ");
    }

    if (!columnExists($mysqli, 'products', 'description_html')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN description_html LONGTEXT NULL
            AFTER description
        ");
        $mysqli->query("
            UPDATE products
            SET description_html = description
            WHERE description_html IS NULL
        ");
    }

    if (!columnExists($mysqli, 'products', 'option_groups_json')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN option_groups_json JSON NULL
            AFTER description_html
        ");
        $mysqli->query("
            UPDATE products
            SET option_groups_json = JSON_ARRAY('Color', 'Storage', 'Size')
            WHERE option_groups_json IS NULL
        ");
    }

    if (!columnExists($mysqli, 'products', 'slug')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN slug VARCHAR(255) NOT NULL DEFAULT ''
            AFTER name
        ");
    }

    if (!columnExists($mysqli, 'products', 'seo_title')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN seo_title VARCHAR(255) NOT NULL DEFAULT ''
            AFTER option_groups_json
        ");
    }

    if (!columnExists($mysqli, 'products', 'seo_description')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN seo_description TEXT NULL
            AFTER seo_title
        ");
    }

    if (!columnExists($mysqli, 'products', 'seo_keywords')) {
        $mysqli->query("
            ALTER TABLE products
            ADD COLUMN seo_keywords TEXT NULL
            AFTER seo_description
        ");
    }

    $mysqli->query("
        CREATE TABLE IF NOT EXISTS product_variants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            color_name VARCHAR(100) NOT NULL,
            color_code VARCHAR(20) DEFAULT NULL,
            storage_value VARCHAR(100) NOT NULL DEFAULT '',
            size_value VARCHAR(100) NOT NULL DEFAULT '',
            price DECIMAL(10,2) NOT NULL,
            price_difference_display VARCHAR(100) NOT NULL DEFAULT '',
            stock INT NOT NULL DEFAULT 0,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_product_variants_product
                FOREIGN KEY (product_id) REFERENCES products(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $mysqli->query("
        CREATE TABLE IF NOT EXISTS product_variant_images (
            id INT AUTO_INCREMENT PRIMARY KEY,
            variant_id INT NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            is_primary TINYINT(1) NOT NULL DEFAULT 0,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_product_variant_images_variant
                FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function ensureBrandsTable(mysqli $mysqli): void
{
    ensureProductCatalogSchema($mysqli);

    $mysqli->query("
        CREATE TABLE IF NOT EXISTS brands (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $mysqli->query("
        INSERT INTO brands (name)
        SELECT DISTINCT p.brand
        FROM products p
        LEFT JOIN brands b ON b.name = p.brand
        WHERE p.brand <> '' AND b.id IS NULL
    ");
}

function findBrandByName(mysqli $mysqli, string $name, ?int $excludeId = null): ?array
{
    $sql = 'SELECT id, name FROM brands WHERE LOWER(name) = LOWER(?)';
    if ($excludeId !== null) {
        $sql .= ' AND id <> ?';
    }

    $stmt = $mysqli->prepare($sql);
    if ($excludeId !== null) {
        $stmt->bind_param('si', $name, $excludeId);
    } else {
        $stmt->bind_param('s', $name);
    }
    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
}

function ensureBrandExists(mysqli $mysqli, string $name): void
{
    $trimmed = trim($name);
    if ($trimmed === '') {
        return;
    }

    if (findBrandByName($mysqli, $trimmed) !== null) {
        return;
    }

    $stmt = $mysqli->prepare('INSERT INTO brands (name) VALUES (?)');
    $stmt->bind_param('s', $trimmed);
    $stmt->execute();
}

function ensureProductViewsTable(mysqli $mysqli): void
{
    $mysqli->query("
        CREATE TABLE IF NOT EXISTS product_views (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            session_key VARCHAR(100) NOT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent VARCHAR(255) DEFAULT NULL,
            viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            viewed_on DATE NOT NULL,
            INDEX idx_product_views_product_day (product_id, viewed_on),
            INDEX idx_product_views_session_day (session_key, viewed_on),
            CONSTRAINT fk_product_views_product
                FOREIGN KEY (product_id) REFERENCES products(id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}
