<?php
session_start();
include('config.php');

// Check if the user is a faculty member
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('You are not a faculty personnel');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    // Check if user ID is set in session
    if (!isset($_SESSION['user_id'])) {
        die("User  ID not set in session.");
    }

    $added_by = $_SESSION['user_id'];

    // Check for existing student_id or email
    $check = $conn->prepare("SELECT * FROM students WHERE student_id = ? OR email = ?");
    if (!$check) {
        die("❌ Error preparing statement: " . $conn->error);
    }
    $check->bind_param("ss", $student_id, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Student with the same ID or email already exists.";
        echo "<script>alert('$error');</script>";
    } else {
        // Prepare the insert statement
        $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, course, added_by) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("❌ Error preparing insert statement: " . $conn->error);
        }
        $stmt->bind_param("ssssi", $student_id, $name, $email, $course, $added_by);

        // Execute the statement
        if ($stmt->execute()) {
            echo "✅ Student successfully added to the database.<br>";
            echo "<a href='student_list.php'>Go back to list</a>";
            exit();
        } else {
            die("❌ Error adding student: " . $stmt->error);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to right, skyblue, purple);
            /* font-family: 'Segoe UI', sans-serif; */
        }

        .navbar {
            background-color: #004085;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body class="bg-light">
    <!-- Pink Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm py-3" style="background-image: linear-gradient(to right, #ff758c, #ff7eb3);">
        <div class="container-fluid">
            <!-- Left: Logo and Title -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-white fw-bold fs-4" href="#">
                <img src="./assets/img/lol.png" alt="Faculty" width="30" height="30" class="rounded-circle">
                Student Information System
            </a>

            <!-- Right: Logout -->
            <div class="ms-auto">
                <a class="btn btn-light px-4 py-2 rounded-pill fw-semibold shadow-sm" href="logout.php">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-success text-white text-center rounded-top-4">
                <h2 class="mb-0">➕ Add New Student</h2>
            </div>

            <div class="card-body bg-light p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Student ID</label>
                        <input type="text" name="student_id" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control shadow-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course</label>
                        <input type="text" name="course" class="form-control shadow-sm" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="faculty_dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">← Back to Dashboard</a>
                        <button type="submit" name="add" class="btn btn-success rounded-pill px-4">Add Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>




</html>