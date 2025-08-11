<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('You are not a faculty personnel');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}

// Fetch students that are not soft-deleted
$students = $conn->query("
    SELECT s.*, u.username AS added_by
    FROM students s
    LEFT JOIN users_tbl u ON s.added_by = u.id
    WHERE s.deleted_by IS NULL
");



if (!$students) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to right, skyblue, purple);
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background-color: #004085;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            margin-top: 50px;
        }

        h2 {
            margin-bottom: 30px;
        }

        .table thead {
            background-color: #004085;
            color: #fff;
        }
    </style>
</head>

<body>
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
            <div class="card-header bg-primary text-white text-center rounded-top-4">
                <h2 class="mb-0">📋 Student List</h2>
            </div>

            <div class="card-body bg-light p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle rounded-3 overflow-hidden">
                        <thead class="table-primary">
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Added By</th>
                                <th>Updated By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($students->num_rows > 0): ?>
                                <?php while ($row = $students->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['student_id']) ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                        <td><?= htmlspecialchars($row['course']) ?></td>
                                        <td><?= htmlspecialchars($row['added_by']) ?></td>
                                        <td><?= htmlspecialchars($row['updated_by']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end">
                    <a href="faculty_dashboard.php" class="btn btn-outline-primary rounded-pill px-4">
                        ← Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>



</body>

</html>