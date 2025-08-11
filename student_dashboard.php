<?php
session_start();
include('config.php');

if (!isset($_SESSION['ID'])) {
    die("You're not a student!!!");
    exit();
}

// Get the student's username from the session
$ID = $_SESSION['ID']; // this should be set at login

// Fetch the student details from the database
$sql = "SELECT name, email, course FROM students WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $ID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
    $student_name = $student['name'];
    $student_email = $student['email'];
    $student_course = $student['course'];
} else {
    // Default/fallback values or redirect to error
    $student_name = "Unknown Student";
    $student_email = "Not available";
    $student_course = "Not available";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-image: linear-gradient(to right, skyblue, purple);
            color: #333;
        }

        .navbar {
            background-color: #004085;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            margin: 0;
            font-size: 22px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }

        .navbar a:hover {
            color: #ffc107;
        }

        .dashboard {
            /* max-width: 500px; */
            margin: 50px auto;
            /* background-color: #ffffff; */
            padding: 300px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .dashboard h2 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .dashboard p {
            margin-bottom: 30px;
            color: #555;
        }

        .options-list {
            list-style: none;
            padding: 0;
        }

        .options-list li {
            margin: 15px 0;
        }

        .options-list a {
            display: block;
            background: #f1f1f1;
            padding: 15px 20px;
            border-radius: 8px;
            text-decoration: none;
            color: #004085;
            font-weight: 500;
            transition: all 0.2s;
        }

        .options-list a:hover {
            background-color: #cce5ff;
            color: #002752;
        }



        @media (max-width: 600px) {
            .dashboard {
                margin: 20px;
                padding: 25px;
            }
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
                <a class="btn px-4 py-2 rounded-pill fw-semibold shadow-sm text-white"
                    href="logout.php"
                    style="background-color: #6f42c1; transition: background-color 0.3s;"
                    onmouseover="this.style.backgroundColor='#5a379d';"
                    onmouseout="this.style.backgroundColor='#6f42c1';">
                    Logout
                </a>
            </div>


        </div>
    </nav>

    <div class="dashboard mx-auto" style="
    max-width: 600px;
    padding: 2.5rem 2rem;
    background: linear-gradient(to bottom right, #f3e8ff, #e0f2fe);
    border-radius: 30px;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
    text-align: center;
    font-family: 'Segoe UI', sans-serif;
">

        <h2 style="color: #5b21b6; font-weight: 700; font-size: 2rem; margin-bottom: 0.5rem;">
            Welcome, <?php echo htmlspecialchars($student_name); ?>!
        </h2>
        <p style="color: #4b5563; font-size: 1.05rem; margin-bottom: 2rem;">
            You are now viewing your personal information.
        </p>

        <div class="student-info" style="
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    ">
            <div style="
            background: #ede9fe;
            padding: 1rem 1.5rem;
            border-radius: 20px;
            font-size: 1.15rem;
            color: #4c1d95;
            transition: transform 0.2s, box-shadow 0.2s;
        " onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                👤 <strong>Name:</strong> <?php echo htmlspecialchars($student_name); ?>
            </div>

            <div style="
            background: #ccfbf1;
            padding: 1rem 1.5rem;
            border-radius: 20px;
            font-size: 1.15rem;
            color: #0f766e;
            transition: transform 0.2s, box-shadow 0.2s;
        " onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                📧 <strong>Email:</strong> <?php echo htmlspecialchars($student_email); ?>
            </div>

            <div style="
            background: #fecaca;
            padding: 1rem 1.5rem;
            border-radius: 20px;
            font-size: 1.15rem;
            color: #b91c1c;
            transition: transform 0.2s, box-shadow 0.2s;
        " onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                🎓 <strong>Course:</strong> <?php echo htmlspecialchars($student_course); ?>
            </div>
        </div>
    </div>



</body>

</html>