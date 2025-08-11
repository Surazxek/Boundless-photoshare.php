<?php
session_start();
require_once 'includes/db.php'; // DB connection

$error = '';
$success = '';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $status = trim($_POST['status']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxFileSize = 10 * 1024 * 1024; // 10MB

        if (!in_array($image['type'], $allowedTypes)) {
            $error = 'Only JPEG, PNG, and GIF files are allowed.';
        } elseif ($image['size'] > $maxFileSize) {
            $error = 'File is too large. Max size is 10MB.';
        } else {
            $fileName = uniqid() . '-' . basename($image['name']);
            $uploadDir = 'uploads/images/';
            $uploadPath = $uploadDir . $fileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); // create directory if not exists
            }

            if (move_uploaded_file($image['tmp_name'], $uploadPath)) {
                // Save only the filename in DB
                $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, status, image, user_id) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$title, $description, $category, $status, $fileName, $userId])) {
                    $success = 'Project uploaded successfully.';
                } else {
                    $error = 'Failed to save the project to the database.';
                }
            } else {
                $error = 'Failed to upload the image.';
            }
        }
    } else {
        $error = 'No image uploaded or there was an error.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Project - Boundless Moments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .main-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100%;
        }
        .content {
            flex: 1;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 25px 0;
            text-align: center;
            font-size: 1.2rem;
        }
        .container {
            padding-bottom: 120px;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="main-wrapper">
    <div class="content container mt-4">
        <h2>Upload a New Project</h2>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php elseif (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="mb-5">
            <input type="hidden" name="add_project" value="1">

            <div class="mb-3">
                <label class="form-label">Project Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option>Marriage</option>
                    <option>College Events</option>
                    <option>Travel</option>
                    <option>Festival</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="">Select Status</option>
                    <option>Working On</option>
                    <option>Completed</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Upload Project</button>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>
</body>
</html>
