<?php
session_start();


$error = "";
if (isset($_POST['login'])) {
    $admin_password = "admin123"; // Change this to your desired password

    $password = $_POST['password'];

    if ($password === $admin_password) {
        header("Location: landing.php");
        $_SESSION['confirmed_faculty'] = true; // mao ni ang gi session, pwede nmo alisdan sa kung unsa ang imong gusto, pero kung mag ilis ka alisdi pud sa pikas
        exit();
    } else {
        $error = "Incorrect password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Portal - Student Information System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-image: linear-gradient(to right, skyblue, purple);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .card h2 {
            font-weight: bold;
        }

        .btn-outline-light:hover {
            background-color: #fff;
            color: #000;
        }

        .btn-primary:hover {
            background-color: #3547b5;
        }

        .card-body {
            padding: 2rem;
        }

        @media (max-width: 768px) {
            .card-body {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="d-flex justify-content-center align-items-center min-vh-100 ">
        <div class="card shadow-lg rounded-4 p-4" style="max-width: 400px; width: 100%;">
            <div class="card-body">
                <h2 class="text-center text-primary mb-4">Admin Login</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                </form>

                <!-- Back Button -->
                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-outline-primary w-100">Back</a>
                </div>
            </div>
        </div>
    </div>



    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>