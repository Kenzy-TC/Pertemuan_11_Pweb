<?php
require_once 'koneksi.php';

// Function to add a new customer
function addCustomer($nama, $alamat, $no_hp) {
    global $pdo;
    
    $sql = "INSERT INTO pelanggan (nama, alamat, no_hp) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nama, $alamat, $no_hp]);
}

// Function to get all customers
function getAllCustomers() {
    global $pdo;
    
    $sql = "SELECT * FROM pelanggan ORDER BY nama ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get customer by ID
function getCustomerById($id) {
    global $pdo;
    
    $sql = "SELECT * FROM pelanggan WHERE id_pelanggan = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to update customer
function updateCustomer($id, $nama, $alamat, $no_hp) {
    global $pdo;
    
    $sql = "UPDATE pelanggan SET nama = ?, alamat = ?, no_hp = ? WHERE id_pelanggan = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nama, $alamat, $no_hp, $id]);
}

// Function to delete customer
function deleteCustomer($id) {
    global $pdo;
    
    $sql = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}
?>