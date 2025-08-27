<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Medicine</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Add Medicine</h2>
    <form action="insert_medicine.php" method="POST">
        <input type="text" name="name" placeholder="Medicine Name" required>
        <input type="text" name="category" placeholder="Category">
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="text" name="supplier" placeholder="Supplier">
        <input type="date" name="expiry_date" required>
        <button type="submit" name="submit">Add Medicine</button>
    </form>
</div>

<?php
require 'conn.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $supplier = $_POST['supplier'];
    $expiry_date = $_POST['expiry_date'];

    $sql = "INSERT INTO medicines (name, category, price, quantity, supplier, expiry_date) 
            VALUES ('$name', '$category', '$price', '$quantity', '$supplier', '$expiry_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>New record created successfully</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

</body>
</html>
