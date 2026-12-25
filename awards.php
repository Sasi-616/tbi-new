<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
        integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Add this in your HTML <head> -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!--stylesheet-->
    <link href="css/style.css" rel="stylesheet">

    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- AOS JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <title>Vignan Incubation Center</title>

      <!-- Website Favicon -->
<link rel="icon" type="image/x-icon" href="images/favicon_io/favicon.ico">
<link rel="icon" type="image/png" sizes="32x32" href="images/favicon_io/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="images/favicon_io/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="images/favicon_io/apple-touch-icon.png">

</head>

<body>

  <!-- Website Preloader -->
  <div id="preloader">
      <div class="loader-content">

          <img src="images/logo01.png" alt="Vignan Logo">

          <div class="loader"></div>

          <p>Loading...</p>

      </div>
  </div>


    <!-- Top Bar -->
  <?php include 'topbar.php'; ?>

    <!--navbar-->
    <nav class="navbar navbar-expand-lg navbar-light bg-white custom-navbar">
        <div class="container py-2" style="max-width: 1300px;">
            <!-- Left Side Logos -->
            <div class="d-flex align-items-center">
                <a href="index.php">
        <img src="images/logo1.png" alt="Vignan TBI Logo" class="nav-logo mr-2 ml-3">
    </a>
                <img src="images/logo2.png" alt="Logo 2" class="logo-small mx-2">
                <img src="images/logo3.png" alt="Logo 3" class="logo-large ml-2">
            </div>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Items -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item ">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="services.php">Services</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="startups.php">Startups</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <!-- Dropdown Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="startupDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Nurturing Startups
                        </a>

                        <div class="dropdown-menu" aria-labelledby="startupDropdown">
                            <a class="dropdown-item" href="pre-incubation.php">PreIncubation Program</a>
                            <a class="dropdown-item" href="incubation.php">Incubation</a>
                            <a class="dropdown-item" href="acceleration.php">Acceleration</a>
                            <a class="dropdown-item" href="services.php">Services</a>
                        </div>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="csr.php">CSR</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="amenities.php">Facilities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- hero -->
    <section class="startup">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-md-6">
                    <p class="mb-1" style="color:#d11d5d; font-weight:600;">VIGNAN TBI</p>
                    <h2 class="startup-title">Awards & <span class="kohli">Recognition</span></h2>
                    <p class="startup-desc" align="justify">
                        Celebrating our journey of innovation, entrepreneurship,
                        and creating impactful startup ecosystems.
                    </p>

                    <!-- Feature 1 -->
                    <div class="mt-4">
                        <a href="#" class="btn-main">Join Acceleration Program</a>
                        <!-- <a href="#" class="btn-outline-custom">Download Brochure</a> -->
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 text-center">
                    <img src="images/img14.png" alt="Startup Support" class="startup-image img-fluid">
                </div>
            </div>
        </div>
    </section>



    <!-- Awards Section -->
    <section class="container custom-container py-5">
        <div class="">

            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="section-title">Awards & Recognition</h2>
                <p class="section-subtitle">
                    Celebrating excellence in innovation, entrepreneurship, and incubation.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- Award 1 -->
                <div class="col-lg-6 col-md-6">
                    <div class="award-card h-100">
                        <div class="award-icon">
                            <i class="fas fa-trophy"></i>
                        </div>

                        <span class="award-year">2024 • 2025</span>

                        <h4 class="award-title">
                            CISCO Thinqbator Excellence in Student Entrepreneurship
                        </h4>

                        <p class="award-text">
                            Recognized for outstanding contribution towards fostering student
                            innovation, entrepreneurship, and startup culture.
                        </p>
                    </div>
                </div>

                <!-- Award 2 -->
                <div class="col-lg-6 col-md-6">
                    <div class="award-card h-100">
                        <div class="award-icon">
                            <i class="fas fa-award"></i>
                        </div>

                        <span class="award-year">Achievement</span>

                        <h4 class="award-title">
                            Bharat Incubator Award
                        </h4>

                        <p class="award-text">
                            Honored for excellence in incubation, startup mentoring, and
                            strengthening the innovation ecosystem.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Timeline Section -->
    <!-- <section class="timeline-section py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2>Our <span class="kohli">Journey</span></h2>
            </div>

            <div class="timeline-box">

                <div class="timeline-item">
                    <span class="timeline-year">2022</span>
                    <h5>Startup Ecosystem Excellence</h5>
                    <p>Recognized for supporting early-stage startup growth.</p>
                </div>

                <div class="timeline-item">
                    <span class="timeline-year">2023</span>
                    <h5>Innovation Leadership Award</h5>
                    <p>Honored for impactful innovation initiatives.</p>
                </div>

                <div class="timeline-item">
                    <span class="timeline-year">2024</span>
                    <h5>CISCO Thinqbator Award</h5>
                    <p>Recognized for student entrepreneurship excellence.</p>
                </div>

                <div class="timeline-item">
                    <span class="timeline-year">2025</span>
                    <h5>Bharat Incubator Award</h5>
                    <p>Honored for incubation excellence.</p>
                </div>

            </div>

        </div>
    </section>
    <style>
        .timeline-item,
        .impact-card {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .timeline-year {
            background: #8C52FF;
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .impact-card h3 {
            color: #8C52FF;
            font-weight: 700;
        }

        .awards-hero {
            background: #f8f9fa;
        }
    </style> -->

    <!-- Impact Section -->
    <section class="py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Recognition Through <span class="kohli">Impact</span></h2>
            </div>

            <div class="row">

                <div class="col-md-3 mb-4">
                    <div class="work-card text-center">
                        <h3>40+</h3>
                        <p>Startups Incubated</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="work-card text-center">
                        <h3>₹5Cr+</h3>
                        <p>Funding Raised</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="work-card text-center">
                        <h3>15+</h3>
                        <p>Mentors</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="work-card text-center">
                        <h3>100+</h3>
                        <p>Innovation Events</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Leadership Message -->
    <section class="py-3 mt-5">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-4 text-center">
                    <img src="images/img42.png" class="img-fluid rounded-circle" alt="leadership">
                </div>

                <div class="col-md-8">
                    <h2 class="section-title mb-4">Message From <span class="kohli">Leadership</span></h2>

                    <p>
                        These recognitions inspire us to continue empowering
                        innovators, supporting entrepreneurs, and building
                        a stronger startup ecosystem.
                    </p>

                    <h5 class="mt-4">– CEO / Director, Vignan TBI</h5>
                </div>

            </div>

        </div>
    </section>


    <br class="hide-on-mobile">
    <!--footer-->
    <?php include "footer.php"; ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll(".gallery-btn");
            const items = document.querySelectorAll(".gallery-item");

            buttons.forEach(btn => {
                btn.addEventListener("click", () => {
                    // remove active from all
                    buttons.forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");

                    const filter = btn.getAttribute("data-filter");

                    items.forEach(item => {
                        if (filter === "all" || item.classList.contains(filter)) {
                            item.style.display = "block";
                        } else {
                            item.style.display = "none";
                        }
                    });
                });
            });
        });
    </script>


    <script>
        const video = document.getElementById('customVideo');
        const playButton = document.getElementById('playButton');

        // Play on play button click
        playButton.addEventListener('click', () => {
            video.play();
            playButton.style.display = 'none';
        });

        // Pause on video click
        video.addEventListener('click', () => {
            if (!video.paused) {
                video.pause();
                playButton.style.display = 'block';
            }
        });

        // On video end, show play button again
        video.addEventListener('ended', () => {
            playButton.style.display = 'block';
        });
    </script>



    <!-- Optional JavaScript; choose one of the two! -->
    <script>
        AOS.init({
            duration: 900,  // Default duration for all animations
            easing: "ease-in-out",
        });
    </script>

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx"
        crossorigin="anonymous"></script>


<script>
(function () {

    const preloader = document.getElementById("preloader");
    const delayTime = 1000; // 1 second

    if (!preloader) return;

    let pageLoaded = document.readyState === "complete";
    let preloaderShown = false;

    // Show preloader only if loading takes more than 1 second
    const showTimer = setTimeout(function () {

        if (!pageLoaded) {
            preloaderShown = true;
            preloader.classList.add("show");
        }

    }, delayTime);

    // Hide preloader when the complete page loads
    window.addEventListener("load", function () {

        pageLoaded = true;
        clearTimeout(showTimer);

        if (preloaderShown) {
            preloader.classList.add("hide");
        }

    });

    // If page is already loaded from browser cache
    if (pageLoaded) {
        clearTimeout(showTimer);
        preloader.classList.add("hide");
    }

})();
</script>

</body>

</html>
