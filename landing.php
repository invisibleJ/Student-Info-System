<?php
session_start();

// akong gi alisdan kay kung katong daan dili jud ta maka sulod kay walay na session pa nga role
// sa landing_confirmation nag session kog confirmed_faculty para mao ang basehan nga faculty nag gamit
include 'config.php';
if (!isset($_SESSION['confirmed_faculty']) || $_SESSION['confirmed_faculty'] !== true) {
    header("Location: landing_confirmation.php");
    exit();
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
        <div class="card shadow-lg rounded-4 overflow-hidden" style="max-width: 900px; width: 100%;">
            <div class="row g-0">
                <!-- Left Side -->
                <div class="col-md-6 bg-primary text-white d-flex flex-column justify-content-center align-items-center p-5">
                    <h2 class="mb-3">Welcome Faculty</h2>
                    <p class="text-center mb-4">Login to manage student records and academic data securely.</p>
                    <a href="faculty_login.php" class="btn btn-outline-light px-4 py-2 rounded-pill">Faculty Login</a>
                </div>

                <!-- Right Side -->
                <div class="col-md-6 bg-white d-flex flex-column justify-content-center align-items-center p-5">
                    <h2 class="mb-3">New Here?</h2>
                    <p class="text-center mb-4">Register to gain access as a faculty member.</p>
                    <a href="faculty_register.php" class="btn btn-primary px-4 py-2 rounded-pill">Faculty Register</a>
                </div>
            </div>

            <!-- Back to Dashboard Button -->
            <div class="text-center py-3 bg-body-tertiary border-top">
                <a href="index.php" class="btn btn-secondary rounded-pill px-4">Back to Dashboard</a>
            </div>
        </div>
    </div>


    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>