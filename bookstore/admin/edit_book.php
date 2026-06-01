<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

// Update Book
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE books SET title='$title', author='$author', 
            price='$price', stock='$stock' WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: manage_books.php");
    exit();
}

// Get Book Details
$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$book = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">📚 Edit Book</a>
        <div>
            <a href="manage_books.php" class="btn btn-secondary btn-sm me-2">Back</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card p-4 shadow">
        <h5>Edit Book Details</h5>
        <form method="POST">
            <div class="mb-3">
                <label>Book Title</label>
                <input type="text" name="title" class="form-control" 
                       value="<?php echo $book['title']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Author</label>
                <input type="text" name="author" class="form-control" 
                       value="<?php echo $book['author']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" 
                       value="<?php echo $book['price']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" 
                       value="<?php echo $book['stock']; ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Update Book</button>
            <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>