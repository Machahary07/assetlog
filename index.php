<?php
// Connect to database
$conn = mysqli_connect("localhost", "root", "", "asset_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission (Add Asset)
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $os_version = $_POST['os_version'];
    $assigned_to = $_POST['assigned_to'];

    $sql = "INSERT INTO assets (name, os_version, assigned_to) 
            VALUES ('$name', '$os_version', '$assigned_to')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit;
}

// Fetch all assets
$result = mysqli_query($conn, "SELECT * FROM assets");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Asset Log System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f3f3f3;
        }

        h2 {
            background: #0055A5;
            color: white;
            padding: 10px;
            width: fit-content;
            border-radius: 5px;
        }

        form {
            background: white;
            padding: 20px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            width: 95%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #aaa;
            border-radius: 4px;
        }

        button {
            margin-top: 10px;
            padding: 8px 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 80%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }

        th {
            background: #0055A5;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .delete-btn {
            color: white;
            background: #dc3545;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #bd2130;
        }
    </style>
</head>
<body>

<h2>Add New Asset</h2>

<form method="POST">
    <label>Asset Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>OS Version:</label><br>
    <input type="text" name="os_version" required><br><br>

    <label>Assigned To:</label><br>
    <input type="text" name="assigned_to" required><br><br>

    <button type="submit" name="submit">Add Asset</button>
</form>

<hr>

<h2>All Assets</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>OS Version</th>
        <th>Assigned To</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['os_version'] ?></td>
            <td><?= $row['assigned_to'] ?></td>
            <td>
                <a class="delete-btn" 
                   href="delete.php?id=<?= $row['id'] ?>" 
                   onclick="return confirm('Delete this asset?');">
                   Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>