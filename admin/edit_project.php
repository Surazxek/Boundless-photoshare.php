<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = (int)$_GET['id'];

// Fetch the project
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    $_SESSION['error'] = "Project not found.";
    header('Location: dashboard.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // If a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/images/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        // Delete old image
        @unlink("../uploads/images/" . $project['image']);

        $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, image = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $description, $image, $status, $id]);
    } else {
        // No new image
        $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, status = ? WHERE id = ?");
        $stmt->execute([$title, $description, $status, $id]);
    }

    $_SESSION['success'] = "Project updated successfully!";
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2>Edit Project</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-4">Back to Dashboard</a>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($project['title']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($project['description']); ?></textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="completed" <?php if ($project['status'] === 'completed') echo 'selected'; ?>>Completed</option>
                <option value="working_on" <?php if ($project['status'] === 'working_on') echo 'selected'; ?>>Working On</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Replace Image (optional)</label>
            <input type="file" name="image" class="form-control">
            <img src="../uploads/images/<?php echo htmlspecialchars($project['image']); ?>" width="200" class="mt-2">
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>

</body>
</html>
