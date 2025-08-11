<!doctype html>
<html lang="en" dir="ltr" data-bs-theme="auto">

<head>

    <!-- Include JavaScript for color modes -->
    <script src="./assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- Change the text within the <title> tag to match the webpage's content -->
    <title>Student Information System</title>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="./assets/libraries/glide/css/glide.core.min.css">
    <link rel="stylesheet" href="./assets/libraries/aos/aos.css">
    <link rel="stylesheet" href="./assets/css/main.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Student Information System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap + Custom CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="./assets/css/custom.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background-image: linear-gradient(to right, skyblue, purple);


            }

            .navbar {
                background-color: #004085;
                color: white;
                padding: 15px 30px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .hero-section {
                min-height: 100vh;
                position: relative;
                background-size: cover;
                background-position: center;
                color: black;
            }

            .hero-overlay {
                position: absolute;
                top: 0;
                left: 0;
                height: 100%;
                width: 100%;
                z-index: 1;
            }

            .hero-content {
                position: relative;
                z-index: 2;
            }

            .video-play-button {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: #fff;
                display: inline-block;
                position: relative;
            }

            .video-play-button::before {
                content: '▶';
                font-size: 30px;
                color: #000;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }

            .btn-secondary-hover:hover {
                background-color: #6c757d !important;
                color: white !important;
            }

            .modal-content {
                background-color: #000;
            }
        </style>
    </head>

<body>

    <nav class="navbar navbar-expand-lg shadow-sm py-3" style="background-image: linear-gradient(to right, #ff758c, #ff7eb3);">
        <div class="container-fluid">
            <!-- Left: Logo and Title -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-white fw-bold fs-4" href="#">
                <img src="./assets/img/lol.png" alt="Faculty" width="30" height="30" class="rounded-circle">
                Student Information System
            </a>


        </div>
    </nav>




    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center position-relative" style="min-height: 100vh; background: linear-gradient(to right, #6a11cb, #2575fc); overflow: hidden;">
        <!-- Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.4); z-index: 1;"></div>

        <!-- Content -->
        <div class="container position-relative z-2 text-white py-5">
            <div class="row align-items-center">
                <div class="col-xl-7 text-center text-xl-start">
                    <h1 class="fw-bold display-3 mb-4">Student Information System</h1>
                    <p class="lead mb-4">
                        A role-based web application that empowers academic institutions to manage student information
                        securely and efficiently. Faculty can manage records; students access only their data.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-xl-start">
                        <a href="student_login.php" class="btn btn-light text-primary btn-lg px-4 py-2 shadow-sm">
                            Student Login
                        </a>
                        <a href="landing_confirmation.php" class="btn btn-outline-light btn-lg px-4 py-2 shadow-sm">
                            Faculty
                        </a>
                    </div>
                </div>

                <!-- Video Button -->
                <div class="col-xl-5 text-center mt-5 mt-xl-0">
                    <a class="btn btn-outline-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg"
                        href="javascript:;" data-bs-toggle="modal"
                        data-bs-target="#videoModal"
                        data-bs-src="https://www.youtube.com/embed/Rht8rS4cR1s"
                        style="width: 80px; height: 80px; font-size: 2rem;">
                        ▶
                    </a>
                    <p class="mt-3 fs-5">Take a rest.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Video Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 rounded">
                <div class="modal-header border-0 p-0">
                    <button type="button"
                        class="btn-close position-absolute top-0 end-0 m-3 bg-white p-2 rounded-circle"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe class="embed-responsive-item iframeVideo rounded" allow="autoplay"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        const videoModal = document.getElementById('videoModal');
        const iframe = videoModal.querySelector('.iframeVideo');

        videoModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const videoSrc = button.getAttribute('data-bs-src');
            iframe.src = videoSrc + "?autoplay=1";
        });

        videoModal.addEventListener('hidden.bs.modal', function() {
            iframe.src = '';
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>