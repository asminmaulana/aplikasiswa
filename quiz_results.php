<?php
require_once 'inc_config.php';

// Definisikan struktur yang diinginkan
$required_columns = [
    'id' => "ALTER TABLE quiz_results ADD COLUMN id INT AUTO_INCREMENT PRIMARY KEY",
    'student_id' => "ALTER TABLE quiz_results ADD COLUMN student_id INT NOT NULL UNIQUE",
    'total_score' => "ALTER TABLE quiz_results ADD COLUMN total_score FLOAT NOT NULL DEFAULT 0",
    'max_score' => "ALTER TABLE quiz_results ADD COLUMN max_score FLOAT NOT NULL DEFAULT 0",
    'percentage' => "ALTER TABLE quiz_results ADD COLUMN percentage FLOAT NOT NULL DEFAULT 0",
    'created_at' => "ALTER TABLE quiz_results ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP"
];

// Cek apakah tabel quiz_results ada
$check_table = $conn->query("SHOW TABLES LIKE 'quiz_results'");
if ($check_table->num_rows == 0) {
    // Tabel belum ada → buat tabel
    $create_sql = "
        CREATE TABLE quiz_results (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL UNIQUE,
            total_score FLOAT NOT NULL DEFAULT 0,
            max_score FLOAT NOT NULL DEFAULT 0,
            percentage FLOAT NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ";
    if ($conn->query($create_sql)) {
        echo "Tabel quiz_results berhasil dibuat.<br>";
    } else {
        echo "Gagal membuat tabel: " . $conn->error;
    }
} else {
    // Tabel sudah ada → cek kolom
    $columns_result = $conn->query("SHOW COLUMNS FROM quiz_results");
    $existing_columns = [];
    while ($col = $columns_result->fetch_assoc()) {
        $existing_columns[] = $col['Field'];
    }

    foreach ($required_columns as $col_name => $alter_sql) {
        if (!in_array($col_name, $existing_columns)) {
            if ($conn->query($alter_sql)) {
                echo "Kolom '$col_name' berhasil ditambahkan.<br>";
            } else {
                echo "Gagal menambahkan kolom '$col_name': " . $conn->error . "<br>";
            }
        } else {
            echo "Kolom '$col_name' sudah ada, dilewati.<br>";
        }
    }
}

$conn->close();
