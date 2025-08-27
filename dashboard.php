<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
    <button onclick="window.location.href='insert_medicine.php'">Add New Medicine</button>
    <button onclick="window.location.href='display_medicines.php'">View Medicines</button>
    <button onclick="window.location.href='logout.php'">Logout</button>
</div>
</body>
</html>
