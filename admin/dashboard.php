<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../admin/login.php');
    exit();
}

// Handle delete request
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    // Fetch image filename before deleting the record
    $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch();

    if ($project) {
        // Delete the image file
        @unlink("../uploads/images/" . $project['image']);

        // Delete the record from database
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$id]);

        $_SESSION['success'] = "Project deleted successfully!";
    } else {
        $_SESSION['error'] = "Project not found.";
    }

    header("Location: dashboard.php");
    exit();
}

// Handle new project upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_project'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $image = $_FILES['image']['name'];
    $target = "../uploads/images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image, $status]);
        $_SESSION['success'] = "Project uploaded successfully!";
    } else {
        $_SESSION['error'] = "Failed to upload image.";
    }

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?></h2>
    <a href="logout.php" class="btn btn-danger mb-4">Logout</a>
    <a href="view_message.php" class="btn btn-info mb-4">View Messages</a>

    <!-- Display success/error messages -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Add New Project Form -->
    <h3>Add New Project</h3>
    <form method="POST" enctype="multipart/form-data" class="mb-5">
        <input type="hidden" name="add_project" value="1">
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Project Title" required>
        </div>
        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Project Description" required></textarea>
        </div>
        <div class="mb-3">
            <select name="status" class="form-select" required>
                <option value="completed">Completed</option>
                <option value="working_on">Working On</option>
            </select>
        </div>
        <div class="mb-3">
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload Project</button>
    </form>

    <!-- List All Projects -->
    <h3>All Projects</h3>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
        while ($row = $stmt->fetch()) {
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="../uploads/images/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Project Image" style="height:200px; object-fit:cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                        <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
                        <a href="edit_project.php?id=<?php echo $row['id']; ?>" class="btn btn-warning me-2">Edit</a>
                        <a href="dashboard.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this project?');">Delete</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>
