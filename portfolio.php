<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Initialize $projects
$projects = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $projects = $stmt->fetchAll();
} catch (PDOException $e) {
    // Optional: Log error
    // echo "DB error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - Boundless Moments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex-grow: 1;
        }

        .portfolio-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
            border-bottom: 1px solid #ddd;
        }

        .portfolio-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .portfolio-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        footer {
            position: sticky;
            bottom: 0;
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px 0;
            font-size: 1.2rem;
            width: 100%;
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container mt-4">
    <h2 class="mb-4 text-center">Your Portfolio</h2>

    <?php if (empty($projects)): ?>
        <div class="alert alert-info text-center">You haven't uploaded any projects yet.</div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($projects as $project): ?>
            <div class="col">
                <div class="card h-100 shadow-sm portfolio-card">
                    <img src="uploads/images/<?= htmlspecialchars($project['image']) ?>" 
                         class="card-img-top portfolio-image" 
                         alt="<?= htmlspecialchars($project['title']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($project['title']) ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                        <p class="text-muted"><strong>Category:</strong> <?= htmlspecialchars($project['category']) ?></p>
                        <p class="text-muted"><strong>Status:</strong> <?= htmlspecialchars($project['status']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
