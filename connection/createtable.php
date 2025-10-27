<?php
try {

    $sql = "CREATE TABLE IF NOT EXISTS urls (
      id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      original_url TEXT NOT NULL,
      alias VARCHAR(100) NOT NULL UNIQUE,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $conn->exec($sql);
} catch (PDOException $e) {
    die("Table creation failed: " . $e->getMessage());
}
