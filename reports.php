<?php
require_once 'auth.php';
require_once 'transaction_management.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Calculate reports
$all_transactions = getAllTransactions();

// Calculate revenue by status
$revenue_by_status = [
    'Proses' => 0,
    'Selesai' => 0,
    'Sudah Diambil' => 0
];

foreach ($all_transactions as $trans) {
    if ($trans['status'] == 'Sudah Diambil') {
        $revenue_by_status['Sudah Diambil'] += $trans['total_harga'];
    } elseif ($trans['status'] == 'Selesai') {
        $revenue_by_status['Selesai'] += $trans['total_harga'];
    } else {
        $revenue_by_status['Proses'] += $trans['total_harga'];
    }
}

// Calculate daily revenue for the last 7 days
$last_week = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_total = 0;
    
    foreach ($all_transactions as $trans) {
        if (substr($trans['tanggal_masuk'], 0, 10) == $date && $trans['status'] == 'Sudah Diambil') {
            $day_total += $trans['total_harga'];
        }
    }
    
    $last_week[$date] = $day_total;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - LaundryCrafty</title>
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
            flex-wrap: wrap;
        }
        
        .stat-box {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 200px;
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
            margin-bottom: 20px;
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
        
        .chart-container {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
        }
        
        .chart-bar {
            height: 30px;
            background-color: #4CAF50;
            margin: 5px 0;
            display: flex;
            align-items: center;
            padding-left: 10px;
            color: white;
            border-radius: 3px;
        }
        
        .chart-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reports - LaundryCrafty</h1>
        <p><a href="index.php" class="btn">Dashboard</a> | 
        <a href="logout.php" class="btn logout">Logout</a></p>
    </div>
    
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-number"><?php echo count($all_transactions); ?></div>
            <div>Total Transactions</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">Rp <?php echo number_format(array_sum($revenue_by_status)); ?></div>
            <div>Total Revenue</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">Rp <?php echo number_format($revenue_by_status['Sudah Diambil']); ?></div>
            <div>Revenue Collected</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">Rp <?php echo number_format($revenue_by_status['Proses'] + $revenue_by_status['Selesai']); ?></div>
            <div>Pending Revenue</div>
        </div>
    </div>
    
    <div class="content">
        <h2>Revenue by Status</h2>
        <div class="chart-container">
            <?php foreach ($revenue_by_status as $status => $amount): ?>
                <div class="chart-label">
                    <span><?php echo $status; ?></span>
                    <span>Rp <?php echo number_format($amount); ?></span>
                </div>
                <div class="chart-bar" style="width: <?php echo (count($revenue_by_status) > 0) ? max(5, (100 * $amount) / max(1, array_sum($revenue_by_status))) : 0; ?>%">
                    Rp <?php echo number_format($amount); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="content">
        <h2>Weekly Revenue (Last 7 Days)</h2>
        <div class="chart-container">
            <?php foreach ($last_week as $date => $amount): ?>
                <div class="chart-label">
                    <span><?php echo $date; ?></span>
                    <span>Rp <?php echo number_format($amount); ?></span>
                </div>
                <div class="chart-bar" style="width: <?php echo (max($last_week) > 0) ? max(5, (100 * $amount) / max(1, max($last_week))) : 0; ?>%">
                    Rp <?php echo number_format($amount); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="content">
        <h2>All Transactions</h2>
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
            </tr>
            <?php foreach($all_transactions as $trans): ?>
            <tr>
                <td><?php echo $trans['id_transaksi']; ?></td>
                <td><?php echo htmlspecialchars($trans['nama_pelanggan']); ?></td>
                <td><?php echo htmlspecialchars($trans['nama_layanan']); ?></td>
                <td><?php echo $trans['tanggal_masuk']; ?></td>
                <td><?php echo $trans['tanggal_selesai']; ?></td>
                <td><?php echo $trans['berat']; ?> kg</td>
                <td>Rp <?php echo number_format($trans['total_harga']); ?></td>
                <td><?php echo $trans['status']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>