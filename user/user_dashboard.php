<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: user_login.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $target = "uploads/images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO user_projects (user_id, title, image) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user'], $title, $image]);
        $success = "Photo uploaded successfully!";
    } else {
        $error = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Boundless Moments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h2>Welcome to Your Dashboard</h2>
    <a href="user_logout.php" class="btn btn-danger mb-4">Logout</a>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data" class="mb-5">
        <div class="mb-3">
            <input type="text" name="title" placeholder="Photo Title" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload Photo</button>
    </form>

    <h3>Your Uploaded Photos</h3>
    <div class="row">
        <?php
        $stmt = $pdo->prepare("SELECT * FROM user_projects WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user']]);
        while ($row = $stmt->fetch()) {
            echo '<div class="col-md-3 mb-4">';
            echo '<div class="card">';
            echo '<img src="uploads/images/' . htmlspecialchars($row['image']) . '" class="card-img-top" style="height:200px; object-fit:cover;">';
            echo '<div class="card-body">';
            echo '<h6 class="card-title">' . htmlspecialchars($row['title']) . '</h6>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
