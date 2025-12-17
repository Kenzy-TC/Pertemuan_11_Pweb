<?php
require_once 'auth.php';
require_once 'customer_management.php';
require_once 'transaction_management.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Get dashboard statistics
$total_customers = count(getAllCustomers());
$total_transactions = count(getAllTransactions());

// Get recent transactions
$recent_transactions = array_slice(getAllTransactions(), 0, 5);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LaundryCrafty</title>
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
        
        .stats-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-box {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            flex: 1;
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #4CAF50;
        }
        
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
        }
        
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin: 5px 0;
        }
        
        .btn:hover {
            background-color: #45a049;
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
        <h1>LaundryCrafty Dashboard</h1>
        <p>Welcome, <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>) | 
        <a href="logout.php" class="btn logout">Logout</a></p>
    </div>
    
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-number"><?php echo $total_customers; ?></div>
            <div>Total Customers</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?php echo $total_transactions; ?></div>
            <div>Total Transactions</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">Rp <?php 
                $total_revenue = 0;
                foreach(getAllTransactions() as $trans) {
                    if($trans['status'] === 'Sudah Diambil') {
                        $total_revenue += $trans['total_harga'];
                    }
                }
                echo number_format($total_revenue);
            ?></div>
            <div>Total Revenue</div>
        </div>
    </div>
    
    <div class="content">
        <h2>Recent Transactions</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Date In</th>
                <th>Status</th>
                <th>Total Price</th>
            </tr>
            <?php foreach($recent_transactions as $trans): ?>
            <tr>
                <td><?php echo $trans['id_transaksi']; ?></td>
                <td><?php echo htmlspecialchars($trans['nama_pelanggan']); ?></td>
                <td><?php echo htmlspecialchars($trans['nama_layanan']); ?></td>
                <td><?php echo $trans['tanggal_masuk']; ?></td>
                <td><strong><?php echo $trans['status']; ?></strong></td>
                <td>Rp <?php echo number_format($trans['total_harga']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        
        <br>
        
        <h2>Quick Actions</h2>
        <a href="customers.php" class="btn">Manage Customers</a>
        <a href="transactions.php" class="btn">Manage Transactions</a>
        <a href="reports.php" class="btn">View Reports</a>
    </div>
</body>
</html>