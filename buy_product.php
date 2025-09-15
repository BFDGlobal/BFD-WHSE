<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header('Location: login.php');
    exit;
}

$product_id = $_GET['id'];

// Fetch product details
$sql = "SELECT * FROM inventory WHERE id = $product_id";
$result = $conn->query($sql);
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quantity = $_POST['quantity'];
    
    if ($quantity > $product['quantity']) {
        $error = "Not enough stock!";
    } else {
        // Create transaction and update stock
        $total_price = $product['price'] * $quantity;
        $client_id = $_SESSION['user_id'];
        
        $conn->query("INSERT INTO transactions (client_id, product_id, quantity, total_price) VALUES ($client_id, $product_id, $quantity, $total_price)");
        $conn->query("UPDATE inventory SET quantity = quantity - $quantity WHERE id = $product_id");

        $success = "Purchase successful!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Product</title>
</head>
<body>
    <h1>Buy Product: <?php echo $product['product_name']; ?></h1>
    <p>Price: $<?php echo $product['price']; ?></p>

    <form method="POST" action="">
        <input type="number" name="quantity" min="1" max="<?php echo $product['quantity']; ?>" required>
        <button type="submit">Buy</button>
    </form>

    <?php if (isset($error)) echo "<p>$error</p>"; ?>
    <?php if (isset($success)) echo "<p>$success</p>"; ?>
</body>
</html>
