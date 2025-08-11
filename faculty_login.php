<?php
// --- FILE: login.php ---
session_start();
include("config.php");

if (!isset($_SESSION['confirmed_faculty']) || $_SESSION['confirmed_faculty'] !== true) {
    header("Location: landing_confirmation.php");
    exit();
}

$loginError = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users_tbl WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'faculty') {
                header("Location: faculty_dashboard.php");
            } else {
                header("Location: student_dashboard.php");
            }
            exit;
        }
    }
    $loginError = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Information System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to right, skyblue, purple);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background-color: #fff;
            border-bottom: none;
        }

        .form-label {
            font-weight: bold;
        }

        .btn-primary {
            background-color: #4e73df;
            border: none;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
        }
    </style>
</head>

<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row justify-content-center w-100">
            <div class="col-lg-5">
                <div class="card shadow rounded-4 p-4">
                    <div class="card-header text-center bg-white border-0">
                        <h2 class="text-primary">Faculty Login</h2>
                        <p class="mb-0">Please login to continue</p>
                        <?php if (!empty($loginError)): ?>
                            <div class="alert alert-danger text-center mt-3 py-2" role="alert">
                                <?= htmlspecialchars($loginError) ?>
                            </div>
                        <?php endif; ?>

                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <!-- Back Button -->
                        <div class="text-center mt-3">
                            <a href="landing.php" class="btn btn-outline-primary w-100">Back</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>