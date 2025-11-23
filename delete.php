 <?php
$conn = mysqli_connect("localhost", "root", "", "asset_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM assets WHERE id = $id");
}

header("Location: index.php");
exit;
?>