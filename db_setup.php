<?php
// Database setup for LaundryCrafty system
// This script will create the database and all required tables

// Database configuration
$host = "localhost";
$dbname = "laundrycrafty";
$username = "root";
$password = "";

try {
    // Create connection without specifying database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create the database if it doesn't exist
    $createDbSql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $pdo->exec($createDbSql);
    echo "Database '$dbname' created successfully or already exists.\n";
    
    // Now connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create pelanggan table
    $pelangganSql = "CREATE TABLE IF NOT EXISTS pelanggan (
        id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        alamat TEXT NOT NULL,
        no_hp VARCHAR(15) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($pelangganSql);
    echo "Table 'pelanggan' created successfully or already exists.\n";
    
    // Create layanan table
    $layananSql = "CREATE TABLE IF NOT EXISTS layanan (
        id_layanan INT AUTO_INCREMENT PRIMARY KEY,
        nama_layanan VARCHAR(50) NOT NULL,
        harga_per_kg DECIMAL(10,2) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($layananSql);
    echo "Table 'layanan' created successfully or already exists.\n";
    
    // Create user table
    $userSql = "CREATE TABLE IF NOT EXISTS user (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'kasir') DEFAULT 'kasir'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($userSql);
    echo "Table 'user' created successfully or already exists.\n";
    
    // Create transaksi table
    $transaksiSql = "CREATE TABLE IF NOT EXISTS transaksi (
        id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
        id_pelanggan INT,
        id_layanan INT,
        tanggal_masuk DATE NOT NULL,
        tanggal_selesai DATE NOT NULL,
        berat DECIMAL(5,2) NOT NULL,
        total_harga DECIMAL(10,2) NOT NULL,
        status ENUM('Proses', 'Selesai', 'Sudah Diambil') DEFAULT 'Proses',
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
        FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($transaksiSql);
    echo "Table 'transaksi' created successfully or already exists.\n";
    
    // Insert sample services if not exists
    $checkLayanan = $pdo->query("SELECT COUNT(*) FROM layanan")->fetchColumn();
    if ($checkLayanan == 0) {
        $insertLayanan = "INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES
            ('Cuci Kering', 8000.00),
            ('Cuci Setrika', 10000.00),
            ('Express', 15000.00)";
        $pdo->exec($insertLayanan);
        echo "Sample services added to 'layanan' table.\n";
    } else {
        echo "Services already exist in 'layanan' table.\n";
    }
    
    // Insert sample admin user if not exists
    $checkUser = $pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();
    if ($checkUser == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertUser = "INSERT INTO user (username, password, role) VALUES ('admin', '$hashedPassword', 'admin')";
        $pdo->exec($insertUser);
        echo "Sample admin user added to 'user' table (username: admin, password: admin123).\n";
    } else {
        echo "Users already exist in 'user' table.\n";
    }
    
    // Insert sample customer if not exists
    $checkPelanggan = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
    if ($checkPelanggan == 0) {
        $insertPelanggan = "INSERT INTO pelanggan (nama, alamat, no_hp) VALUES 
            ('John Doe', 'Jl. Contoh No. 123', '081234567890'),
            ('Jane Smith', 'Jl. Merdeka No. 456', '082345678901')";
        $pdo->exec($insertPelanggan);
        echo "Sample customers added to 'pelanggan' table.\n";
    } else {
        echo "Customers already exist in 'pelanggan' table.\n";
    }
    
    echo "\nDatabase setup completed successfully!\n";
    echo "You can now access the LaundryCrafty system.\n";
    
} catch(PDOException $e) {
    die("Database setup failed: " . $e->getMessage());
}
?>