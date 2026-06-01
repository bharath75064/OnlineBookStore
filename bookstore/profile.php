<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';

// Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (!empty($_FILES['image']['name'])) {
        $img_name = time() . '_' . $_FILES['image']['name'];
        $upload_dir = __DIR__ . '/uploads/';
        $upload_path = $upload_dir . $img_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            mysqli_query($conn, "UPDATE users SET name='$name', email='$email', image='$img_name' WHERE id=$user_id");
            $success = "Profile updated with picture!";
        } else {
            $success = "Picture upload failed!";
        }
    } else {
        mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$user_id");
        $success = "Profile updated!";
    }

    $_SESSION['name'] = $name;
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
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
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <h5 class="text-center mb-3">My Profile</h5>

                <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="text-center mb-3">
                    <?php if(!empty($user['image'])): ?>
                    <img src="uploads/<?php echo $user['image']; ?>" 
                         class="rounded-circle" width="100" height="100"
                         style="object-fit:cover;">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/100" 
                         class="rounded-circle" width="100" height="100">
                    <?php endif; ?>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo $user['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?php echo $user['email']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Profile Picture</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>