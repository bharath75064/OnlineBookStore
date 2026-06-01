<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Place Order
if (isset($_POST['order'])) {
    $book_id = $_POST['book_id'];
    $quantity = $_POST['quantity'];

    // Get book price
    $book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE id=$book_id"));
    $total = $book['price'] * $quantity;

    // Insert order
    $sql = "INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')";
    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);

    // Insert order item
    mysqli_query($conn, "INSERT INTO order_items (order_id, book_id, quantity, price) 
                         VALUES ('$order_id', '$book_id', '$quantity', '{$book['price']}')");

    // Reduce stock
    mysqli_query($conn, "UPDATE books SET stock=stock-$quantity WHERE id=$book_id");

    header("Location: orders.php");
    exit();
}

// Get user orders
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Bookstore</a>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4>My Orders</h4>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($order = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td>₹<?php echo $order['total']; ?></td>
                <td><?php echo $order['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>