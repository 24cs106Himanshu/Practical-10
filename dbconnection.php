<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login_system";

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

try {
    $conn->select_db($db);
} catch (mysqli_sql_exception $e) {
    $createDbSql = "CREATE DATABASE IF NOT EXISTS `" . $conn->real_escape_string($db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    try {
        $conn->query($createDbSql);
        $conn->select_db($db);
    } catch (mysqli_sql_exception $e2) {
        die("Failed to create or select database {$db}: " . $e2->getMessage());
    }
}

$createUsers = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    $conn->query($createUsers);
} catch (mysqli_sql_exception $e) {
    die("Failed to create users table: " . $e->getMessage());
}

try {
    $check = $conn->query("SELECT COUNT(*) AS cnt FROM users");
    if ($check) {
        $row = $check->fetch_assoc();
        if (isset($row['cnt']) && (int)$row['cnt'] === 0) {
            $sampleUser = 'admin';
            $samplePass = md5('admin123');
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param('ss', $sampleUser, $samplePass);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log('DB setup warning: ' . $e->getMessage());
}

?>