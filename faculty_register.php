<?php
session_start();
include("config.php");

$alert = ""; // Prepare alert variable

if (!isset($_SESSION['confirmed_faculty']) || $_SESSION['confirmed_faculty'] !== true) {
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username already exists
    $checkStmt = $conn->prepare("SELECT * FROM users_tbl WHERE username = ?");
    if ($checkStmt) {
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $alert = "<div class='alert alert-danger text-center mt-3'>Username already exists. Please choose another.</div>";
        } else {
            // Insert new faculty
            $stmt = $conn->prepare("INSERT INTO users_tbl (firstname, lastname, username, password, role) VALUES (?, ?, ?, ?, 'faculty')");
            if ($stmt) {
                $stmt->bind_param("ssss", $firstname, $lastname, $username, $password);
                $stmt->execute();
                $alert = "<div class='alert alert-success text-center mt-3'>Faculty registered successfully!</div>";
                $stmt->close();
            } else {
                $alert = "<div class='alert alert-danger text-center mt-3'>Prepare failed: " . $conn->error . "</div>";
            }
        }

        $checkStmt->close();
    } else {
        $alert = "<div class='alert alert-danger text-center mt-3'>Prepare failed: " . $conn->error . "</div>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Information System</title>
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
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background-color: #fff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4">
                    <div class="card-header text-center">
                        <h3 class="text-success">Register</h3>
                        <p class="mb-0">Create a new account</p>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Firstname</label>
                                <input type="text" name="firstname" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lastname</label>
                                <input type="text" name="lastname" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="faculty">Faculty</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Register</button>

                            <!-- ✅ Alert shows here -->
                            <?= $alert ?>

                            <div class="text-center mt-3">
                                <a href="landing.php" class="btn btn-outline-primary w-100">Back</a>
                            </div>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="faculty_login.php">Already have an account? Login here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>