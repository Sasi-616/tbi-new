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
                    <li class="nav-item dropdown active">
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
                    <li class="nav-item">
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


    <!-- HERO -->
    <section class="startup">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-md-6">
                    <h2 class="startup-title">Scale Your Startup With <span class="kohli">Incubation</span></h2>
                    <p class="startup-desc" align="justify">
                        Transform your validated startup into a scalable business with
                        expert mentorship, funding access, infrastructure, and strategic
                        market connections at Vignan TBI.
                    </p>

                    <!-- Feature 1 -->
                    <div class="my-4">
                        <a href="https://api.whatsapp.com/send/?phone=918500897550&text=Hi+I+want+to+apply+for+Incubation+at+Vignan+TBI&type=phone_number&app_absent=0" class="btn-main">Apply for Incubation</a>
                        <!-- <a href="#" class="btn-outline-custom">Download Brochure</a> -->
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 text-center">
                    <img src="images/img1.jpg" alt="Startup Support" class="startup-image img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- HIGHLIGHTS -->
    <section class="incubate-section py-5">
        <div class="container">
            <!-- Heading -->
            <h2 class="text-center mb-5">What You Get at <span class="kohli">Vignan TBI</span></h2>

            <!-- Row 1: Three Cards -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-people-fill mb-3" style="font-size: 36px;"></i>
                        <h5>Expert Mentorship</h5>
                        <p>Work closely with startup mentors, domain experts, and industry leaders.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-cash-stack mb-3" style="font-size: 36px;"></i>
                        <h5>Funding Support</h5>
                        <p>Access angel investors, venture capital, grants, and seed funding opportunities.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-building mb-3" style="font-size: 36px;"></i>
                        <h5>Infrastructure Access</h5>
                        <p>Get access to labs, coworking spaces, prototyping facilities, and research centers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- PROGRAM JOURNEY -->
    <section class="py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    Startup <span class="kohli">Journey</span>
                </h2>
            </div>
            <div class="row g-5 justify-content-center mx-auto" style="column-gap: 50px;">
                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>01 - Startup Selection</h6>
                    <p>Evaluation of startup idea, team, and market potential.</p>
                </div>

                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>02 - Product Validation</h6>
                    <p>Build MVP, test assumptions, and validate market fit.
                </div>

                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>03 - Business Scaling</h6>
                    <p>Revenue strategies, market expansion, and partnerships.</p>
                </div>

                <div class="timeline-box col-md-5 " data-aos="fade-up">
                    <h6>04 - Investment Ready</h6>
                    <p>Pitch preparation, investor connects, and fundraising.</p>
                </div>
            </div>
        </div>
    </section>

<!-- Who Can Apply -->
    <section class="bg-white py-5 mt-4">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-md-6 text-center">
                    <img src="images/img86.jpg" alt="Startup Support" class="startup-image img-fluid">
                </div>

                <div class="col-md-6 px-md-4 px-2 py-5">
                    <h2 class="section-title mb-4">Who Can <span class="kohli">Apply?</span></h2>
         
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Student Founders</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Faculty Innovators</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Alumni Entrepreneurs</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Early-Stage Startups</h5>
                        </div>
                    </div>

                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Deep-Tech & Social Innovation Ventures</h5>
                        </div>
                    </div>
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
        function toggleFAQ(id) {
            const clicked = document.getElementById(id);
            const isOpen = clicked.classList.contains("active");

            // Close all open items
            document.querySelectorAll(".faq-item.active").forEach(function (item) {
                item.classList.remove("active");
                item.querySelector(".faq-icon").className =
                    "bi bi-chevron-down faq-icon";
            });

            // Open clicked one (if it was closed)
            if (!isOpen) {
                clicked.classList.add("active");
                clicked.querySelector(".faq-icon").className =
                    "bi bi-chevron-up faq-icon";
            }
        }
    </script>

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
