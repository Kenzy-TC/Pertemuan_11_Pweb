<?php
require_once 'auth.php';
require_once 'transaction_management.php';
require_once 'customer_management.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_transaction'])) {
        $id_pelanggan = $_POST['id_pelanggan'];
        $id_layanan = $_POST['id_layanan'];
        $tanggal_masuk = $_POST['tanggal_masuk'];
        $tanggal_selesai = $_POST['tanggal_selesai'];
        $berat = $_POST['berat'];
        $total_harga = $_POST['total_harga'];
        $status = $_POST['status'];
        
        if (!empty($id_pelanggan) && !empty($id_layanan) && !empty($tanggal_masuk) && !empty($tanggal_selesai) && !empty($berat) && !empty($total_harga)) {
            if (addTransaction($id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status)) {
                $message = "Transaction added successfully!";
            } else {
                $message = "Error adding transaction.";
            }
        } else {
            $message = "All required fields are required.";
        }
    } elseif (isset($_POST['update_transaction'])) {
        $id = $_POST['id'];
        $id_pelanggan = $_POST['id_pelanggan'];
        $id_layanan = $_POST['id_layanan'];
        $tanggal_masuk = $_POST['tanggal_masuk'];
        $tanggal_selesai = $_POST['tanggal_selesai'];
        $berat = $_POST['berat'];
        $total_harga = $_POST['total_harga'];
        $status = $_POST['status'];
        
        if (!empty($id_pelanggan) && !empty($id_layanan) && !empty($tanggal_masuk) && !empty($tanggal_selesai) && !empty($berat) && !empty($total_harga)) {
            if (updateTransaction($id, $id_pelanggan, $id_layanan, $tanggal_masuk, $tanggal_selesai, $berat, $total_harga, $status)) {
                $message = "Transaction updated successfully!";
            } else {
                $message = "Error updating transaction.";
            }
        } else {
            $message = "All required fields are required.";
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        if (deleteTransaction($id)) {
            $message = "Transaction deleted successfully!";
        } else {
            $message = "Error deleting transaction.";
        }
    } elseif (isset($_GET['update_status'])) {
        $id = $_GET['id'];
        $status = $_GET['status'];
        if (updateTransactionStatus($id, $status)) {
            $message = "Transaction status updated successfully!";
        } else {
            $message = "Error updating transaction status.";
        }
    }
}

$transactions = getAllTransactions();
$customers = getAllCustomers();
$editing_transaction = null;

if (isset($_GET['edit'])) {
    $editing_transaction = getTransactionById($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Management - LaundryCrafty</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
        }
        
        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 5px 0;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: #45a049;
        }
        
        .btn-delete {
            background-color: #f44336;
        }
        
        .btn-delete:hover {
            background-color: #d32f2f;
        }
        
        .btn-edit {
            background-color: #2196F3;
        }
        
        .btn-edit:hover {
            background-color: #0b7dda;
        }
        
        .btn-status {
            background-color: #FF9800;
        }
        
        .btn-status:hover {
            background-color: #e68900;
        }
        
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            color: white;
        }
        
        .success {
            background-color: #4CAF50;
        }
        
        .error {
            background-color: #f44336;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
        }
        
        .status-proses {
            background-color: #2196F3;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
        }
        
        .status-selesai {
            background-color: #FF9800;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
        }
        
        .status-diambil {
            background-color: #4CAF50;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
        }
        
        .logout {
            float: right;
            background-color: #f44336;
        }
        
        .logout:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Transaction Management - LaundryCrafty</h1>
        <p><a href="index.php" class="btn">Dashboard</a> | 
        <a href="logout.php" class="btn logout">Logout</a></p>
    </div>
    
    <div class="content">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <h2><?php echo $editing_transaction ? 'Edit Transaction' : 'Add New Transaction'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $editing_transaction ? $editing_transaction['id_transaksi'] : ''; ?>">
            <div class="form-group">
                <label for="id_pelanggan">Customer:</label>
                <select id="id_pelanggan" name="id_pelanggan" required>
                    <option value="">Select Customer</option>
                    <?php foreach($customers as $customer): ?>
                        <option value="<?php echo $customer['id_pelanggan']; ?>" 
                            <?php echo ($editing_transaction && $editing_transaction['id_pelanggan'] == $customer['id_pelanggan']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($customer['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="id_layanan">Service:</label>
                <select id="id_layanan" name="id_layanan" required>
                    <option value="">Select Service</option>
                    <option value="1" <?php echo ($editing_transaction && $editing_transaction['id_layanan'] == 1) ? 'selected' : ''; ?>>Cuci Kering</option>
                    <option value="2" <?php echo ($editing_transaction && $editing_transaction['id_layanan'] == 2) ? 'selected' : ''; ?>>Cuci Setrika</option>
                    <option value="3" <?php echo ($editing_transaction && $editing_transaction['id_layanan'] == 3) ? 'selected' : ''; ?>>Express</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="tanggal_masuk">Date In:</label>
                <input type="date" id="tanggal_masuk" name="tanggal_masuk" 
                       value="<?php echo $editing_transaction ? $editing_transaction['tanggal_masuk'] : date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tanggal_selesai">Date Out:</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" 
                       value="<?php echo $editing_transaction ? $editing_transaction['tanggal_selesai'] : date('Y-m-d', strtotime('+3 days')); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="berat">Weight (kg):</label>
                <input type="number" id="berat" name="berat" step="0.01" 
                       value="<?php echo $editing_transaction ? $editing_transaction['berat'] : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="total_harga">Total Price:</label>
                <input type="number" id="total_harga" name="total_harga" 
                       value="<?php echo $editing_transaction ? $editing_transaction['total_harga'] : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="Proses" <?php echo ($editing_transaction && $editing_transaction['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                    <option value="Selesai" <?php echo ($editing_transaction && $editing_transaction['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                    <option value="Sudah Diambil" <?php echo ($editing_transaction && $editing_transaction['status'] == 'Sudah Diambil') ? 'selected' : ''; ?>>Sudah Diambil</option>
                </select>
            </div>
            
            <button type="submit" name="<?php echo $editing_transaction ? 'update_transaction' : 'add_transaction'; ?>" class="btn">
                <?php echo $editing_transaction ? 'Update Transaction' : 'Add Transaction'; ?>
            </button>
            
            <?php if ($editing_transaction): ?>
                <a href="transactions.php" class="btn">Cancel</a>
            <?php endif; ?>
        </form>
        
        <h2>Transaction List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Date In</th>
                <th>Date Out</th>
                <th>Weight</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach($transactions as $transaction): ?>
            <tr>
                <td><?php echo $transaction['id_transaksi']; ?></td>
                <td><?php echo htmlspecialchars($transaction['nama_pelanggan']); ?></td>
                <td><?php echo htmlspecialchars($transaction['nama_layanan']); ?></td>
                <td><?php echo $transaction['tanggal_masuk']; ?></td>
                <td><?php echo $transaction['tanggal_selesai']; ?></td>
                <td><?php echo $transaction['berat']; ?> kg</td>
                <td>Rp <?php echo number_format($transaction['total_harga']); ?></td>
                <td><span class="status-<?php echo str_replace(' ', '-', strtolower($transaction['status'])); ?>"><?php echo $transaction['status']; ?></span></td>
                <td>
                    <a href="transactions.php?edit=<?php echo $transaction['id_transaksi']; ?>" class="btn btn-edit">Edit</a>
                    <a href="transactions.php?delete=<?php echo $transaction['id_transaksi']; ?>" class="btn btn-delete" 
                       onclick="return confirm('Are you sure you want to delete this transaction?')">Delete</a>
                    <?php if ($transaction['status'] != 'Sudah Diambil'): ?>
                        <a href="transactions.php?update_status=<?php echo $transaction['id_transaksi']; ?>&status=Sudah Diambil" 
                           class="btn btn-status" onclick="return confirm('Mark as taken?')">Mark Taken</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>