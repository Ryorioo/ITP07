<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'dummyjson_app');
define('DB_USER', 'root');         
define('DB_PASS', '');             
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    try {
        $tmp = new PDO("mysql:host=".DB_HOST.";charset=".DB_CHARSET, DB_USER, DB_PASS, $options);
        $tmp->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e2) {
        die('<div style="font-family:sans-serif;padding:40px;color:#b91c1c;">
            <h2>Database Connection Error</h2>
            <p>Please check your MySQL credentials in <code>db.php</code>.</p>
            <pre>'.$e2->getMessage().'</pre>
        </div>');
    }
}

$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        full_name   VARCHAR(120) NOT NULL,
        email       VARCHAR(180) NOT NULL UNIQUE,
        username    VARCHAR(80)  NOT NULL UNIQUE,
        password    VARCHAR(255) NOT NULL,
        created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
