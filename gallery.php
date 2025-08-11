<?php
session_start();
require_once 'includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Handle category filter
$selected_category = $_GET['category'] ?? '';

// Base SQL query
$sql = "SELECT p.*, u.username, u.email, 
               (SELECT AVG(rating) FROM ratings WHERE project_id = p.id) AS average_rating
        FROM projects p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.status = 'completed'";

$params = [];

if (!empty($selected_category)) {
    $sql .= " AND p.category = ?";
    $params[] = $selected_category;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$projects = $stmt->fetchAll();

// Handle ratings submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['rate_project'])) {
    $project_id = $_POST['project_id'];
    $rating = $_POST['rating'];

    // Check if the user has already rated this project
    $stmt = $pdo->prepare("SELECT * FROM ratings WHERE project_id = ? AND user_id = ?");
    $stmt->execute([$project_id, $user_id]);

    if ($stmt->rowCount() > 0) {
        $error = "You have already rated this project.";
    } else {
        // Insert the rating into the database
        $stmt = $pdo->prepare("INSERT INTO ratings (project_id, user_id, rating) VALUES (?, ?, ?)");
        if ($stmt->execute([$project_id, $user_id, $rating])) {
            // Update the average rating in the projects table
            $stmt = $pdo->prepare("UPDATE projects SET average_rating = 
                                    (SELECT AVG(rating) FROM ratings WHERE project_id = ?) WHERE id = ?");
            $stmt->execute([$project_id, $project_id]);
            $success = "Your rating has been submitted.";
        } else {
            $error = "Failed to submit rating.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gallery - Boundless Moments</title>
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

        .gallery-card {
            transition: transform 0.3s ease-in-out;
        }

        .gallery-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .gallery-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            text-align: center;
            font-size: 1.2rem;
            width: 100%;
            box-sizing: border-box;
        }

        .container {
            padding-bottom: 100px;
        }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="container mt-4">
    <h2 class="mb-4 text-center">Gallery</h2>

    <!-- Filter Form -->
    <form method="GET" class="mb-4 text-center">
        <label for="category" class="form-label me-2">Filter by Category:</label>
        <select name="category" id="category" class="form-select d-inline-block w-auto">
            <option value="">All</option>
            <option value="Marriage" <?php if ($selected_category === 'Marriage') echo 'selected'; ?>>Marriage</option>
            <option value="College Events" <?php if ($selected_category === 'College Events') echo 'selected'; ?>>College Events</option>
            <option value="Travel" <?php if ($selected_category === 'Travel') echo 'selected'; ?>>Travel</option>
            <option value="Festival" <?php if ($selected_category === 'Festival') echo 'selected'; ?>>Festival</option>
        </select>
        <button type="submit" class="btn btn-secondary ms-2">Apply</button>
    </form>

    <?php if (empty($projects)): ?>
        <div class="alert alert-info">No completed projects<?php echo $selected_category ? " in $selected_category" : ""; ?>.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($projects as $project): ?>
            <div class="col">
                <div class="card h-100 shadow-sm gallery-card">
                    <img src="uploads/images/<?php echo htmlspecialchars($project['image']); ?>" class="card-img-top gallery-image" alt="<?php echo htmlspecialchars($project['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>

                        <p><strong>Uploaded by:</strong> <?php echo htmlspecialchars($project['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($project['email']); ?></p>
                        <p><strong>Category:</strong> <?php echo htmlspecialchars($project['category']); ?></p>

                        <p><strong>Average Rating:</strong> 
                            <?php echo $project['average_rating'] ? number_format($project['average_rating'], 2) : 'No ratings yet'; ?>
                        </p>

                        <?php if ($user_id != $project['user_id']): ?>
                            <form method="POST">
                                <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rate this project:</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="1">1 - Poor</option>
                                        <option value="2">2 - Fair</option>
                                        <option value="3">3 - Good</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="5">5 - Excellent</option>
                                    </select>
                                </div>
                                <button type="submit" name="rate_project" class="btn btn-primary">Submit Rating</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
