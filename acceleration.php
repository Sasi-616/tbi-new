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
                    <p class="mb-1" style="color:#d11d5d; font-weight:600;">VIGNAN TBI</p>
                    <h2 class="startup-title">Accelerate Your <span class="kohli">Startup Growth</span></h2>
                    <p class="startup-desc" align="justify">
                        Built your product? Found early traction?
                        Now scale faster with investor access, strategic mentorship,
                        market expansion, and growth partnerships through Vignan TBI.
                    </p>

                    <!-- Feature 1 -->
                    <div class="my-4">
                        <a href="https://api.whatsapp.com/send/?phone=918500897550&text=Hi+I+want+to+apply+for+Acceleration+at+Vignan+TBI&type=phone_number&app_absent=0" class="btn-main">Join Acceleration Program</a>
                        <!-- <a href="#" class="btn-outline-custom">Download Brochure</a> -->
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 text-center">
                    <img src="images/img72.jpg" alt="Startup Support" class="startup-image img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- HIGHLIGHTS -->
    <section class="incubate-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">What You Get at <span class="kohli">Vignan TBI</span></h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-cash-coin mb-3" style="font-size: 36px;"></i>
                        <h5>Investor Access</h5>
                        <p>Connect with angels, VCs, and strategic investors.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-globe mb-3" style="font-size: 36px;"></i>
                        <h5>Market Expansion</h5>
                        <p>Expand into new markets and industry segments.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-diagram-3 mb-3" style="font-size: 36px;"></i>
                        <h5>Strategic Partnerships</h5>
                        <p>Collaborate with corporates and ecosystem partners.</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="bi bi-graph-up-arrow mb-3" style="font-size: 36px;"></i>
                        <h5>Revenue Growth</h5>
                        <p>Build scalable sales and revenue systems.</p>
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
                    Growth <span class="kohli">Roadmap</span>
                </h2>
            </div>
            <div class="row g-5 justify-content-center mx-auto" style="column-gap: 50px;">
                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>01 - Business Audit</h6>
                    <p>Analyze traction, metrics, customers, and opportunities.</p>
                </div>

                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>02 - Growth Strategy</h6>
                    <p>Design expansion, pricing, and market strategy.</p>
                </div>

                <div class="timeline-box col-md-5" data-aos="fade-up">
                    <h6>03 - Investor Readiness</h6>
                    <p>Pitch refinement, valuation, and fundraising prep.</p>
                </div>

                <div class="timeline-box col-md-5 " data-aos="fade-up">
                    <h6>04 - Scale Execution</h6>
                    <p>Market entry, partnerships, and business scaling.</p>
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
                            <h5>Startups with MVP</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Revenue-generating ventures</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Seed-stage startups</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Tech-enabled businesses</h5>
                        </div>
                    </div>
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Scalable business models</h5>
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