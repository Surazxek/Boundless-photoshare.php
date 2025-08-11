<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="path-to-your-bootstrap.css"> <!-- if not already included -->
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }
        .main-wrapper {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1;
        }

        /* Set the footer to always stay at the bottom */
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            left: 0;
            background-color: #343a40;
            color: white;
            padding: 25px 0;
            text-align: center;
            font-size: 1.2rem
        }

        .container {
            padding-bottom: 100px; /* Adjust this value based on the footer height */
        }
    </style>
</head>
<body>
<div class="main-wrapper">
    <div class="content">
        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';

            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);

            $success_message = "Thank you for reaching out! We'll get back to you soon.";
        }
        ?>

        <div class="container mt-5">
            <h2 class="text-center mb-4">Contact Us</h2>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success text-center">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form method="POST" action="contact.php" class="card p-4 shadow-sm bg-light">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message:</label>
                            <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>
</body>
</html>

