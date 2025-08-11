<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    echo "<script>alert('You are not a faculty personnel');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}

$faculty_name = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Faculty Dashboard</title>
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

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: white;
        }



        .dashboard {
            padding: 60px 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-dashboard {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            border-radius: 8px;
        }

        .logout-link {
            color: #ffc107;
        }

        .logout-link:hover {
            color: #fff;
            text-decoration: underline;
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




    <!-- Fullscreen Centered Container -->
    <div class="container-fluid d-flex justify-content-center align-items-center flex-column" style="min-height: 100vh;">
        <div class="container text-center">

            <!-- Welcome Message at the Top -->
            <div class="mb-5">
                <div class="p-4 rounded-4 shadow bg-light border border-2 border-primary-subtle">
                    <h1 class="display-5 fw-bold text-primary mb-2 animate__animated animate__fadeInDown">
                        Welcome, <span class="text-dark">Prof. <?= htmlspecialchars($faculty_name); ?></span>!
                    </h1>
                    <p class="lead text-muted">You're logged in as Faculty. Select an option below to manage student records.</p>
                </div>
            </div>


            <!-- First Row -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0" style="background-color: #f3e8ff;">
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #60b6d3ff;">Student List</h5>
                            <a href="student_list.php" class="btn btn-primary btn-dashboard w-100" style="background-color: #68c1d7ff; color: white;">
                                Go to Student List
                            </a>
                        </div>
                    </div>
                </div>




                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0" style="background-color: #f3e8ff;"> <!-- light violet background -->
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #6b21a8;">Add Student</h5> <!-- deep violet text -->
                            <a href="add_student.php" class="btn btn-primary btn-dashboard w-100" style="background-color: #a855f7; color: white;">
                                Go to Add Student
                            </a>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Second Row -->
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0"> <!-- light violet background -->
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #5968c5ff;">Update Student</h5> <!-- deep violet text -->
                            <a href="update_student.php" class="btn btn-primary btn-dashboard w-100" style="background-color: #3474ceff; color: white;">
                                Go to Update Student
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0"> <!-- light violet background -->
                        <div class="card-body">
                            <h5 class="card-title mb-3" style="color: #dd4646ff;">Delete Student</h5> <!-- deep violet text -->
                            <a href="delete_student.php" class="btn btn-primary btn-dashboard w-100" style="background-color: #de5050ff; color: white;">
                                Go to Delete Student
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>


</body>

</html>