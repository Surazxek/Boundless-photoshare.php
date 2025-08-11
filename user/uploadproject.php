<?php
session_start();
require_once 'includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    $target = "uploads/images/" . basename($image);
    $user_id = $_SESSION['user_id'];  // Get the logged-in user's ID

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, user_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $image, $user_id]);  // Store the user_id with the image
        $success = "Project uploaded successfully!";
    } else {
        $error = "Failed to upload image.";
    }
}
?>
