<?php
// Database reset script for LaundryCrafty system
// This script will drop and recreate the database

// Database configuration
$host = "localhost";
$dbname = "laundrycrafty";
$username = "root";
$password = "";

if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    echo "<h2>WARNING: This will delete all data in the '$dbname' database!</h2>";
    echo "<p>Are you sure you want to reset the database? This action cannot be undone.</p>";
    echo "<a href='?confirm=yes' style='background-color: #f44336; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;'>YES, RESET DATABASE</a> | ";
    echo "<a href='index.php' style='background-color: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;'>NO, GO BACK</a>";
    exit;
}

try {
    // Create connection without specifying database first
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop the database if it exists
    $dropDbSql = "DROP DATABASE IF EXISTS $dbname";
    $pdo->exec($dropDbSql);
    echo "Database '$dbname' dropped successfully.\n";
    
    // Recreate the database
    $createDbSql = "CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $pdo->exec($createDbSql);
    echo "Database '$dbname' recreated successfully.\n";
    
    // Connect to the new database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Recreate pelanggan table
    $pelangganSql = "CREATE TABLE pelanggan (
        id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        alamat TEXT NOT NULL,
        no_hp VARCHAR(15) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($pelangganSql);
    echo "Table 'pelanggan' recreated successfully.\n";
    
    // Recreate layanan table
    $layananSql = "CREATE TABLE layanan (
        id_layanan INT AUTO_INCREMENT PRIMARY KEY,
        nama_layanan VARCHAR(50) NOT NULL,
        harga_per_kg DECIMAL(10,2) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($layananSql);
    echo "Table 'layanan' recreated successfully.\n";
    
    // Recreate user table
    $userSql = "CREATE TABLE user (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'kasir') DEFAULT 'kasir'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($userSql);
    echo "Table 'user' recreated successfully.\n";
    
    // Recreate transaksi table
    $transaksiSql = "CREATE TABLE transaksi (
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
    echo "Table 'transaksi' recreated successfully.\n";
    
    // Insert default data
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $insertUser = "INSERT INTO user (username, password, role) VALUES ('admin', '$hashedPassword', 'admin')";
    $pdo->exec($insertUser);
    echo "Default admin user added (username: admin, password: admin123).\n";
    
    $insertLayanan = "INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES
        ('Cuci Kering', 8000.00),
        ('Cuci Setrika', 10000.00),
        ('Express', 15000.00)";
    $pdo->exec($insertLayanan);
    echo "Default services added.\n";
    
    $insertPelanggan = "INSERT INTO pelanggan (nama, alamat, no_hp) VALUES 
        ('John Doe', 'Jl. Contoh No. 123', '081234567890'),
        ('Jane Smith', 'Jl. Merdeka No. 456', '082345678901')";
    $pdo->exec($insertPelanggan);
    echo "Sample customers added.\n";
    
    echo "\nDatabase reset completed successfully!\n";
    echo "<br><a href='index.php' style='background-color: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;'>Go to Dashboard</a>\n";
    
} catch(PDOException $e) {
    die("Database reset failed: " . $e->getMessage());
}
?>