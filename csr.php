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

    <!-- startup -->
    <section class="startup">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-md-6">
                    <h2 class="startup-title">A Legacy of <span class="kohli">Social Impact</span></h2>
                    <p class="startup-desc" align="justify">
                        Vignan TBI provides a strategic platform for corporates to fulfill their social responsibility
                        by nurturing innovation that solves real-world problems.
                    </p>

                    <!-- Feature 1 -->
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Bridging Inequality</h5>
                            <p>We provide infrastructure to those with ideas but no resources.</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>Regional Growth</h5>
                            <p>Our focus is on transforming regional job seekers into job creators.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 text-center">
                    

                        <img src="logos/img34.jpg" alt="Event Image" class="img-fluid lanch-img">
                </div>
            </div>
        </div>
    </section>

    <!--why incubate cards-->
    <section class="incubate-section py-5">
        <div class="container">
            <!-- Heading -->
            <h2 class="text-center mb-5">Why Partner with <span class="kohli">Vignan TBI</span></h2>

            <!-- Row 1: Three Cards -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-handshake-angle csr-icons"></i>
                        <h5>Expert Mentorship</h5>
                        <p>Lend your corporate expertise to guide startups through complex industrial challenges.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-seedling csr-icons"></i>
                        <h5>ESG Alignment</h5>
                        <p>Directly impact the UN Sustainable Development Goals through our curated startup cohorts.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-microscope csr-icons"></i>
                        <h5>R&D Access</h5>
                        <p>Collaborate on groundbreaking research using our 15+ specialized
                            technical labs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--startup page bg-cards-->
    <section class="idea-section py-2">
        <div class="container">
            <!-- Heading -->
            <h2 class="text-center mb-5">Our Commitment To <br><span class="kohli"> Progress</span></h2>

            <!-- Row: 4 Gradient Cards -->
            <div class="row">
                <!-- Card 1 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card1 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Economic Growth</h5>
                        <p align="justify">We have deployed 60L+ in seed funds to support early-stage innovation and
                            local employment.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card2 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Inclusive Tech</h5>
                        <p align="justify">Ensuring tech-based solutions reach biotech, green energy, and healthcare
                            sectors.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card3 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Student Success</h5>
                        <p align="justify">Empowering student innovators to transform their academic curiosity into
                            real-world ventures.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card4 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Startup Scaling</h5>
                        <p align="justify">Helping 30+ startups raise 5Cr+ in funding to date through strategic
                            networking.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CSR Impact Numbers -->
    <section class="csr-impact idea-section py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our <span class="kohli"> Impact</span> in Numbers</h2>
            <div class="row work-card1 text-center mx-auto">

                <div class="col-md-3 col-12 mb-4">
                    <div class="impact-box">
                        <h3>₹60L+</h3>
                        <p>Seed Funding Enabled</p>
                    </div>
                </div>

                <div class="col-md-3 col-12 mb-4">
                    <div class="impact-box">
                        <h3>40+</h3>
                        <p>Startups Supported</p>
                    </div>
                </div>

                <div class="col-md-3 col-12 mb-4">
                    <div class="impact-box">
                        <h3>15,000+</h3>
                        <p>Students Ecosystem</p>
                    </div>
                </div>

                <div class="col-md-3 col-12 mb-4">
                    <div class="impact-box">
                        <h3>700+</h3>
                        <p>Faculty Mentors</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CSR Focus Areas -->
    <section class="idea-section py-3 ">
        <div class="container">
            <h2 class="text-center mb-5">CSR <span class="kohli"> Focus Areas</span></h2>

            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="visit-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-seedling csr-icons"></i>
                        <h5>Agriculture Innovation</h5>
                        <p>Empowering startups solving farmer and food security challenges.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="visit-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-bolt csr-icons"></i>
                        <h5>Clean Energy</h5>
                        <p>Supporting renewable energy and sustainability solutions.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="visit-card text-center h-100 d-flex flex-column">
                        <i class="fa-solid fa-user-graduate csr-icons"></i>
                        <h5>Student Entrepreneurship</h5>
                        <p>Helping student innovators build impactful ventures.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Partnership Models -->
    <section class="idea-section py-3">
        <div class="container">

            <h2 class="text-center mb-5">
                Ways to <span class="kohli">Partner</span> With Us
            </h2>

            <div class="row">

                <div class="col-md-3 mb-4">
                    <div class="idea-card card1 text-white  h-100 d-flex flex-column">
                        <!-- <i class="fa-solid fa-handshake-angle csr-icons"></i> -->
                        <h5>Corporate Sponsorship</h5>
                        <p>Support startup cohorts and innovation challenges.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="idea-card card3 text-white  h-100 d-flex flex-column">
                        <!-- <i class="fa-solid fa-handshake-angle csr-icons"></i> -->
                        <h5>Startup Grants</h5>
                        <p>Fund high-potential student and early-stage ventures.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="idea-card card3 text-white  h-100 d-flex flex-column">
                        <!-- <i class="fa-solid fa-handshake-angle csr-icons"></i> -->
                        <h5>Innovation Labs</h5>
                        <p>Sponsor labs focused on domain-specific innovation.</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="idea-card card4 text-white  h-100 d-flex flex-column">
                        <!-- <i class="fa-solid fa-handshake-angle csr-icons"></i> -->
                        <h5>Mentorship Network</h5>
                        <p>Guide startups with corporate expertise.</p>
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
