<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('You are not a faculty personnel');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}


if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $updated_by = $_SESSION['username']; // Or faculty ID, if stored

    // Update with updated_by
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=?, updated_by=? WHERE student_id=?");
    $stmt->bind_param("ssssi", $name, $email, $course, $updated_by, $id);
    $stmt->execute();
}


$students = $conn->query("SELECT * FROM students WHERE deleted_by IS NULL");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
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
            <div class="card-header bg-primary text-white text-center rounded-top-4">
                <h2 class="mb-0">📋 Update Student Records</h2>
            </div>

            <div class="card-body bg-light">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $students->fetch_assoc()): ?>
                                <tr>
                                    <form method="POST">
                                        <td class="fw-semibold"><?= $row['student_id'] ?></td>
                                        <td><input type="text" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>" class="form-control form-control-sm"></td>
                                        <td><input type="email" name="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>" class="form-control form-control-sm"></td>
                                        <td><input type="text" name="course" value="<?= htmlspecialchars($row['course'] ?? '') ?>" class="form-control form-control-sm"></td>
                                        <td>
                                            <input type="hidden" name="id" value="<?= $row['student_id'] ?>">
                                            <button type="submit" name="update" class="btn btn-sm btn-outline-success rounded-pill px-3">Update</button>
                                        </td>
                                    </form>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <a href="faculty_dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">← Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>