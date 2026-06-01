<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Bookstore</a>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2">Dashboard</a>
            <a href="orders.php" class="btn btn-info btn-sm me-2">My Orders</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- Search Bar -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search books..." 
                   value="<?php echo $search; ?>">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

    <div class="row">
        <?php while($book = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow">
                <div class="card-body">
                    <h5><?php echo $book['title']; ?></h5>
                    <p>✍️ <?php echo $book['author']; ?></p>
                    <p>💰 ₹<?php echo $book['price']; ?></p>
                    <p>📦 Stock: <?php echo $book['stock']; ?></p>

                    <?php if($book['stock'] > 0): ?>
                    <form method="POST" action="orders.php">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        <div class="input-group mb-2">
                            <input type="number" name="quantity" class="form-control" 
                                   value="1" min="1" max="<?php echo $book['stock']; ?>">
                            <button type="submit" name="order" class="btn btn-success">Order</button>
                        </div>
                    </form>
                    <?php else: ?>
                    <span class="badge bg-danger">Out of Stock</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($result) == 0): ?>
        <p class="text-muted">No books found!</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>