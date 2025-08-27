<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Medicine</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Update Medicine</h2>
    <?php
    require 'conn.php';

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM medicines WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
    ?>
    <form action="update_medicine.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <input type="text" name="category" value="<?php echo $row['category']; ?>">
        <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required>
        <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" required>
        <input type="text" name="supplier" value="<?php echo $row['supplier']; ?>">
        <input type="date" name="expiry_date" value="<?php echo $row['expiry_date']; ?>" required>
        <button type="submit" name="update">Update Medicine</button>
    </form>
    <?php
    }

    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $supplier = $_POST['supplier'];
        $expiry_date = $_POST['expiry_date'];

        $sql = "UPDATE medicines SET name='$name', category='$category', price='$price', quantity='$quantity', supplier='$supplier', expiry_date='$expiry_date' WHERE id='$id'";

        if (mysqli_query($conn, $sql)) {
            echo "<p>Record updated successfully</p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>
