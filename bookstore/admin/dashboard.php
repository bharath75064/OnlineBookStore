<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM books"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Admin Panel</a>
        <div>
            <a href="manage_books.php" class="btn btn-warning btn-sm me-2">Manage Books</a>
            <a href="manage_users.php" class="btn btn-info btn-sm me-2">Manage Users</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4>Admin Dashboard</h4>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card text-white bg-primary p-3 text-center">
                <h5>Total Users</h5>
                <h2><?php echo $total_users; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success p-3 text-center">
                <h5>Total Books</h5>
                <h2><?php echo $total_books; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning p-3 text-center">
                <h5>Total Orders</h5>
                <h2><?php echo $total_orders; ?></h2>
            </div>
        </div>
    </div>
</div>
</body>
</html>