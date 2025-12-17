# LaundryCrafty System

## Setup Instructions
### 1. Requirements
- You must have XAMPP (or a comparable web server supporting PHP and MySQL) installed.
- Ensure the Apache and MySQL services are running in your XAMPP Control Panel.

### 2. Database Initialization
- Place all system files into your web server's document root (e.g., the htdocs folder in XAMPP).
- Initiate the database setup by navigating to the following URL in your browser:http://localhost/your-folder-name/db_setup.php(Replace "your-folder-name" with the actual directory name)
- This script will automatically create the necessary laundrycrafty database and all required tables.

### 3. Database Connection Configuration
- If your local MySQL credentials differ from the standard settings, please edit the koneksi.php file:
   ```
   Default Username: root
   Default Password: `` (empty)
   Default Host: localhost
   Database Name: laundrycrafty
   ```
### 4. System Access
- Open your web browser and go to: http://localhost/your-folder-name/index.php
- Log in using the default administrator credentials provided below:
  ```
  Username: admin
  Password: admin123
  ```
  
### 5. Available Modules
The system provides the following main pages:
- index.php - The administrative dashboard with operational statistics.
- login.php - The system authentication page.
- customers.php - Module for managing customer information.
- transactions.php - Module for handling and updating laundry transactions.
- reports.php - Financial reporting section.
- logout.php - Logout utility.

### 6. Default User Details

```
Username: admin
Password: admin123
Role: admin
```

### Core Functionality
- User authentication.
- Comprehensive customer management (CRUD operations).
- Transaction handling, including status updates.
- Financial reporting generation.
