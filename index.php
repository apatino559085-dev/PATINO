<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>
</head>
<body>
    <h2>Transaction Form</h2>
    <form action="process.php" method="POST">
        Item Name: <input type="text" name="item" required><br><br>
        Price: <input type="number" name="price" step="0.01" required><br><br>
        Quantity: <input type="number" name="quantity" required><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
