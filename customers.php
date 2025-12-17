<?php
require_once 'auth.php';
require_once 'customer_management.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_customer'])) {
        $nama = trim($_POST['nama']);
        $alamat = trim($_POST['alamat']);
        $no_hp = trim($_POST['no_hp']);
        
        if (!empty($nama) && !empty($alamat) && !empty($no_hp)) {
            if (addCustomer($nama, $alamat, $no_hp)) {
                $message = "Customer added successfully!";
            } else {
                $message = "Error adding customer.";
            }
        } else {
            $message = "All fields are required.";
        }
    } elseif (isset($_POST['update_customer'])) {
        $id = $_POST['id'];
        $nama = trim($_POST['nama']);
        $alamat = trim($_POST['alamat']);
        $no_hp = trim($_POST['no_hp']);
        
        if (!empty($nama) && !empty($alamat) && !empty($no_hp)) {
            if (updateCustomer($id, $nama, $alamat, $no_hp)) {
                $message = "Customer updated successfully!";
            } else {
                $message = "Error updating customer.";
            }
        } else {
            $message = "All fields are required.";
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        if (deleteCustomer($id)) {
            $message = "Customer deleted successfully!";
        } else {
            $message = "Error deleting customer.";
        }
    }
}

$customers = getAllCustomers();
$editing_customer = null;

if (isset($_GET['edit'])) {
    $editing_customer = getCustomerById($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - LaundryCrafty</title>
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
        
        input[type="text"], input[type="tel"] {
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
        <h1>Customer Management - LaundryCrafty</h1>
        <p><a href="index.php" class="btn">Dashboard</a> | 
        <a href="logout.php" class="btn logout">Logout</a></p>
    </div>
    
    <div class="content">
        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <h2><?php echo $editing_customer ? 'Edit Customer' : 'Add New Customer'; ?></h2>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $editing_customer ? $editing_customer['id_pelanggan'] : ''; ?>">
            <div class="form-group">
                <label for="nama">Name:</label>
                <input type="text" id="nama" name="nama" value="<?php echo $editing_customer ? htmlspecialchars($editing_customer['nama']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="alamat">Address:</label>
                <input type="text" id="alamat" name="alamat" value="<?php echo $editing_customer ? htmlspecialchars($editing_customer['alamat']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="no_hp">Phone Number:</label>
                <input type="tel" id="no_hp" name="no_hp" value="<?php echo $editing_customer ? htmlspecialchars($editing_customer['no_hp']) : ''; ?>" required>
            </div>
            
            <button type="submit" name="<?php echo $editing_customer ? 'update_customer' : 'add_customer'; ?>" class="btn">
                <?php echo $editing_customer ? 'Update Customer' : 'Add Customer'; ?>
            </button>
            
            <?php if ($editing_customer): ?>
                <a href="customers.php" class="btn">Cancel</a>
            <?php endif; ?>
        </form>
        
        <h2>Customer List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone Number</th>
                <th>Actions</th>
            </tr>
            <?php foreach($customers as $customer): ?>
            <tr>
                <td><?php echo $customer['id_pelanggan']; ?></td>
                <td><?php echo htmlspecialchars($customer['nama']); ?></td>
                <td><?php echo htmlspecialchars($customer['alamat']); ?></td>
                <td><?php echo htmlspecialchars($customer['no_hp']); ?></td>
                <td>
                    <a href="customers.php?edit=<?php echo $customer['id_pelanggan']; ?>" class="btn btn-edit">Edit</a>
                    <a href="customers.php?delete=<?php echo $customer['id_pelanggan']; ?>" class="btn btn-delete" 
                       onclick="return confirm('Are you sure you want to delete this customer?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>