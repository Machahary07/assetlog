# AssetLog - Simple Asset Management System

A lightweight PHP application for tracking company assets with a MySQL database backend.

![AssetLog Interface](img/12.png)

## Features

- Add new assets with name, OS version, and assignee
- View all assets in a responsive table
- Delete assets with confirmation
- Simple and intuitive user interface

## Prerequisites

- WAMP Server (or similar local development environment)
- PHP 7.0 or higher
- MySQL database

## Installation Steps

### 1. Create Project Directory

Navigate to your WAMP www directory and create the project folder:

![Creating project files](img/10.png)

```bash
C:\wamp64\www>cd assetlog
C:\wamp64\www\assetlog>echo. > index.php
C:\wamp64\www\assetlog>echo. > delete.php
```

### 2. Database Setup

Open phpMyAdmin and create a new database:

![Database creation](img/13.png)

Create a database named `asset_db`.

### 3. Create Assets Table

In your newly created database, execute the following SQL to create the assets table:

![Table creation](img/16.png)

```sql
CREATE TABLE assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    os_version VARCHAR(50),
    assigned_to VARCHAR(100)
);
```

### 4. Insert Sample Data

Insert initial sample data into the assets table:

![Sample data insertion](img/15.png)

```sql
INSERT INTO assets (name, os_version, assigned_to)
VALUES
('Office Laptop HP', 'Windows 10', 'Amit'),
('Desktop Dell', 'Windows 11', 'Neha'),
('Printer Canon LBP', 'N/A', 'Reception');
```

### 5. Configure Database Connection

Ensure the database connection settings in both [index.php](file:///c%3A/wamp64/www/assetlog/index.php) and [delete.php](file:///c%3A/wamp64/www/assetlog/delete.php) match your environment:

```php
$conn = mysqli_connect("localhost", "root", "", "asset_db");
```

### 6. Access the Application

Start your WAMP server and navigate to:
```
http://localhost/assetlog/
```

## Usage

### Adding New Assets

Click on the "Add New Asset" form to enter asset details:

![Add new asset interface](img/11.png)

Fill in the:
- Asset Name
- OS Version
- Assigned To

Click "Add Asset" to save.

### Viewing All Assets

All assets are displayed in a table with their details:

![All assets view](img/14.png)

### Deleting Assets

To delete an asset, click the "Delete" button next to the asset entry. A confirmation dialog will appear before deletion.

## File Structure

```
assetlog/
│
├── index.php      # Main application file with add/view functionality
├── delete.php     # Handles asset deletion
├── README.md      # This file
└── img/           # Documentation images
    ├── 10.png
    ├── 11.png
    ├── 12.png
    ├── 13.png
    ├── 14.png
    ├── 15.png
    └── 16.png
```

## Security Note

This is a basic implementation for demonstration purposes. In a production environment, you should:
- Use prepared statements to prevent SQL injection
- Implement proper authentication and authorization
- Validate and sanitize all user inputs
- Use HTTPS for secure communication

## Contributing

This is a simple educational project. Feel free to fork and enhance with additional features like:
- Edit/update functionality
- User authentication
- Asset categories
- Search and filtering
- Export to CSV/PDF

## License

This project is open source and available under the MIT License.