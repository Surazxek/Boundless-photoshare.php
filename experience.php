<?php
session_start();
require_once 'includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // Get the logged-in user's ID

// Fetch the user's experience
$stmt = $pdo->prepare("SELECT experience FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch the user's projects
$projects_stmt = $pdo->prepare("SELECT id, title FROM projects WHERE user_id = ?");
$projects_stmt->execute([$user_id]);
$projects = $projects_stmt->fetchAll();

// Fetch ratings for each project
$project_ratings = [];
foreach ($projects as $project) {
    $ratings_stmt = $pdo->prepare("SELECT u.username, u.email, r.rating 
                                  FROM ratings r 
                                  JOIN users u ON r.user_id = u.id
                                  WHERE r.project_id = ?");
    $ratings_stmt->execute([$project['id']]);
    $ratings = $ratings_stmt->fetchAll();
    
    $project_ratings[$project['id']] = $ratings;
}

// Fetch average rating of the user across all projects
$ratings_stmt = $pdo->prepare("SELECT COALESCE(AVG(rating), 0) AS average_rating FROM ratings WHERE user_id = ?");
$ratings_stmt->execute([$user_id]);
$ratings = $ratings_stmt->fetch();

$average_rating = round($ratings['average_rating'], 2);

if ($user) {
    $experience = $user['experience'];
} else {
    $experience = "No experience provided.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Experience - Boundless Moments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Ensure the body and html take up the full height */
        html, body {
            height: 100%;
            margin: 0;
        }

        /* Flexbox layout to ensure the footer stays at the bottom */
        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex-grow: 1;
        }

        /* Footer styles */
        footer {
            position: sticky;
            bottom: 0;
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 50px 0;
            width: 100%;
            font-size: 1.3rem;
            box-sizing: border-box;
        }

    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="container mt-4">
    <h2>Your Experience</h2>

    <?php if (!empty($experience)): ?>
        <div class="card shadow-sm p-3 mb-4">
            <h5 class="card-title">User Experience:</h5>
            <p class="card-text"><?php echo nl2br(htmlspecialchars($experience)); ?></p>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            You haven't added any experience yet. Please update your profile.
        </div>
    <?php endif; ?>

    <h3>Your Received Ratings</h3>
    <?php foreach ($projects as $project): ?>
        <div class="card shadow-sm p-3 mb-4">
            <h5 class="card-title"><?php echo htmlspecialchars($project['title']); ?> - Ratings</h5>
            <?php if (isset($project_ratings[$project['id']]) && count($project_ratings[$project['id']]) > 0): ?>
                <ul>
                    <?php foreach ($project_ratings[$project['id']] as $rating): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($rating['username']); ?> (<?php echo htmlspecialchars($rating['email']); ?>)</strong>
                            - Rating: <?php echo $rating['rating']; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No ratings yet for this project.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
