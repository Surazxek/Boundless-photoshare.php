<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginType = $_POST['login_type'] ?? '';

    if ($loginType === 'admin') {
        header("Location: admin/login.php");
        exit();
    } elseif ($loginType === 'user') {
        header("Location: user/user_login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Choose Login Type</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow p-4">
                    <h3 class="card-title text-center mb-4">Login</h3>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="login_type" class="form-label">Select login type:</label>
                            <select name="login_type" id="login_type" class="form-select" required>
                                <option value="">-- Choose Option --</option>
                                <option value="user">Normal User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
