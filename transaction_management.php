<?php
require_once 'koneksi.php';

// Function to add a new transaction
function addTransaction($id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status = 'Proses') {
    global $pdo;
    
    $sql = "INSERT INTO transaksi (id_pelanggan, id_layanan, tanggal_masuk, tanggal_selesai, berat, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status]);
}

// Function to get all transactions
function getAllTransactions() {
    global $pdo;
    
    $sql = "SELECT t.*, p.nama as nama_pelanggan, l.nama_layanan 
            FROM transaksi t 
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
            JOIN layanan l ON t.id_layanan = l.id_layanan 
            ORDER BY t.tanggal_masuk DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get transaction by ID
function getTransactionById($id) {
    global $pdo;
    
    $sql = "SELECT t.*, p.nama as nama_pelanggan, l.nama_layanan 
            FROM transaksi t 
            JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
            JOIN layanan l ON t.id_layanan = l.id_layanan 
            WHERE t.id_transaksi = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to update transaction status
function updateTransactionStatus($id, $status) {
    global $pdo;
    
    $sql = "UPDATE transaksi SET status = ? WHERE id_transaksi = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$status, $id]);
}

// Function to update transaction
function updateTransaction($id, $id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status) {
    global $pdo;
    
    $sql = "UPDATE transaksi SET id_pelanggan = ?, id_layanan = ?, tanggal_masuk = ?, tanggal_selesai = ?, berat = ?, total_harga = ?, status = ? WHERE id_transaksi = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status, $id]);
}

// Function to delete transaction
function deleteTransaction($id) {
    global $pdo;
    
    $sql = "DELETE FROM transaksi WHERE id_transaksi = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>