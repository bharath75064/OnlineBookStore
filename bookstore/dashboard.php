<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Bookstore</a>
        <div>
            <span class="text-white me-3">Welcome, <?php echo $_SESSION['name']; ?>!</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h4>Welcome to Bookstore Dashboard!</h4>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card text-white bg-primary p-3 text-center">
                <h5>Browse Books</h5>
                <a href="books.php" class="btn btn-light mt-2">View Books</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success p-3 text-center">
                <h5>My Orders</h5>
                <a href="orders.php" class="btn btn-light mt-2">View Orders</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning p-3 text-center">
                <h5>My Profile</h5>
                <a href="profile.php" class="btn btn-light mt-2">View Profile</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>