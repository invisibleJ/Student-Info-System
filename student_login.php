<?php

session_start();
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $ID = $_POST['ID'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ? AND name = ?");
    $stmt->bind_param("ss", $ID, $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); // Fetch the student record
        $_SESSION['ID'] = $row['student_id']; // Store student ID in session
        header("Location: student_dashboard.php");
        exit(); // Always call exit after header redirect
    } else {
        $loginError = "Invalid student ID or name. Please try again.";
    }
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
   
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card p-4">
                    <div class="card-header text-center">
                        <h2 class="text-primary">Student Login</h2>
                        <p class="mb-0">Please login to continue</p>

                        <?php if (!empty($loginError)): ?>
                            <div class="alert alert-danger text-center mt-3 mb-0 px-2 py-1" role="alert">
                                <?= htmlspecialchars($loginError) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">

                        <form method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="ID" class="form-label">ID</label>
                                <input type="text" name="ID" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                            <div class="text-center mt-3">
                                <a href="index.php" class="btn btn-outline-primary w-100">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>