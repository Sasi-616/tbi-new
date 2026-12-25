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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
            <a class="nav-link dropdown-toggle" href="#" id="startupDropdown" role="button" data-toggle="dropdown"
              aria-haspopup="true" aria-expanded="false">
              Nurturing Startups
            </a>

            <div class="dropdown-menu" aria-labelledby="startupDropdown">
              <a class="dropdown-item" href="pre-incubation.php">PreIncubation Program</a>
              <a class="dropdown-item" href="incubation.php">Incubation</a>
              <a class="dropdown-item" href="acceleration.php">Acceleration</a>
              <a class="dropdown-item" href="services.php">Services</a>
            </div>
          </li>
          <li class="nav-item ">
            <a class="nav-link" href="csr.php">CSR</a>
          </li>
          <li class="nav-item active">
            <a class="nav-link" href="amenities.php">Facilities</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- about section-->
  <section class="believe">
    <div class="container-fluid about-bg">
      <div class="container about-content">
        <div class="row">
          <div class="col-sm-8">
            <p>Facilities</p>
            <h2>World-Class Infrastructure for Startup Success</h2>
            <span class="hero-desc">Empowering entrepreneurs with cutting-edge labs, research centers,
              collaborative spaces, and advanced technical ecosystems.</span>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= FACILITIES HERO ================= -->
  <!-- <section class="">
    <div class="container exchange text-center">
        <p class="amenities-subtitle">FACILITIES</p>
        <h2 class="amenities-title">
            World-Class <span class="kohli">Infrastructure</span> for 
            Startup <span class="kohli">Success</span>
        </h2>
        <p class="hero-desc">
            Empowering entrepreneurs with cutting-edge labs, research centers,
            collaborative spaces, and advanced technical ecosystems.
        </p>
    </div>
</section> -->

  <!--facilities page-->
  <div class="container exchange text-center">
    <!-- Section Heading -->
    <!-- <p class="amenities-subtitle">Amenities</p>
  <h2 class="amenities-title">Accelerate <span class="kohli">Innovation</span> in a Purpose-Built <br><span class="kohli">Ecosystem</span></h2> -->
    <h2 class="amenities-title">Startup <span class="kohli">Amenities</span></h2>

    <!-- Amenities Grid -->
    <div class="row mt-4">
      <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card card2 text-left p-3 h-100">
          <img src="logos/img10.png" alt="Startup Labs" width="40">
          <h5 class="text-white">Startup Labs</h5>
          <p class="text-white" align="justify">Access R&D labs and prototyping spaces equipped for experimentation.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card card1 text-left p-3 h-100">
          <img src="logos/img11.png" alt="High-Speed Internet" width="40">
          <h5 class="text-white">High-Speed Internet</h5>
          <p class="text-white" align="justify">Stay connected with ultra-fast Wi-Fi to support seamless research and
            cloud tools.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card card3 text-left p-3 h-100">
          <img src="logos/img12.png" alt="Mentorship Rooms" width="40">
          <h5 class="text-white">Mentorship Rooms</h5>
          <p class="text-white" align="justify">Hold 1:1 sessions and strategy discussions in confidential, comfortable
            environments.</p>
        </div>
      </div>

      <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card card4 text-left p-3 h-100">
          <img src="logos/img13.png" alt="24/7 Facility Access" width="40">
          <h5 class="text-white">24/7 Facility Access</h5>
          <p class="text-white" align="justify">Enjoy round-the-clock access to labs and workspaces — because ideas
            don’t follow a 9 to 5.</p>
        </div>
      </div>
    <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card card2 text-left p-3 h-100">
        <img src="logos/img14.png" alt="Event & Pitch Halls" width="40">
        <h5 class="text-white">Event & Pitch Halls</h5>
        <p class="text-white" align="justify">Host demo days, pitch competitions, and workshops in modern event spaces.
        </p>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card card1 text-left p-3 h-100">
        <img src="logos/img15.png" alt="Private Cabins" width="40">
        <h5 class="text-white">Private Cabins</h5>
        <p class="text-white" align="justify">Focus in distraction-free cabins ideal for founders and startup teams.</p>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card card3 text-left p-3 h-100">
        <img src="logos/img16.png" alt="Networking Zones" width="40">
        <h5 class="text-white">Networking Zones</h5>
        <p class="text-white" align="justify">Interact with fellow innovators, mentors, and investors in informal yet
          impactful zones.</p>
      </div>
    </div>

    <div class="col-sm-6 col-lg-3 mb-4">
      <div class="card card4 text-left p-3 h-100">
        <img src="logos/img17.png" alt="Flexible Seating" width="40">
        <h5 class="text-white">Flexible Seating</h5>
        <p class="text-white" align="justify">Pick your perfect spot daily — from open desks to quiet corners.</p>
      </div>
    </div>
    </div>
  </div>

  <!-- ================= CENTERS OF EXCELLENCE ================= -->
  <section class="incubate-section py-5">
    <div class="container">

      <div class="text-center mb-5">
        <h2 class="section-title">Centers of <span class="kohli">Excellence</span></h2>
        <p class="mb-0">Advanced technical ecosystems designed for innovation.</p>
      </div>

      <div class="row">

        <div class="col-md-3 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-robot mb-3" style="font-size: 32px;"></i>
            <h5>AI & ML</h5>
            <p class="mb-0">Artificial Intelligence, Machine Learning, Data Science.</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-microchip mb-3" style="font-size: 32px;"></i>
            <h5>IoT</h5>
            <p>Embedded Systems, Smart Devices, Sensor Networks.</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-cogs mb-3" style="font-size: 32px;"></i>
            <h5>Robotics</h5>
            <p class="mb-0">Automation, Control Systems, Industrial Robotics.</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-shield-alt mb-3" style="font-size: 32px;"></i>
            <h5>Cyber Security</h5>
            <p class="mb-0">Cloud Infrastructure, Security Systems, Digital Safety.</p>
          </div>
        </div>

      </div>

    </div>
  </section>


  <!-- ================= RESEARCH CENTERS ================= -->
  <section class="research-section bg-light py-5">
    <div class="container">

      <div class="text-center mb-5">
        <h2 class="section-title">Research <span class="kohli">Centers</span></h2>
      </div>

      <div class="row">

        <div class="col-md-6 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-dna mb-3" style="font-size: 32px;"></i>
            <h5>Biotechnology Research</h5>
            <p>Advanced biological systems, healthcare, and innovation.</p>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-leaf mb-3" style="font-size: 32px;"></i>
            <h5>Agri Innovation Center</h5>
            <p>Smart agriculture, sustainability, and food technology.</p>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-bolt mb-3" style="font-size: 32px;"></i>
            <h5>Energy Research</h5>
            <p>Renewable energy systems and green technologies.</p>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="visit-card text-center h-100 d-flex flex-column">
            <i class="fas fa-heartbeat mb-3" style="font-size: 32px;"></i>
            <h5>Healthcare Innovation</h5>
            <p>Medical devices, diagnostics, and healthcare solutions.</p>
          </div>
        </div>

      </div>

    </div>
  </section>


  <!-- ================= MAJOR INFRASTRUCTURE ================= -->
  <section class="py-5">
    <div class="container">

      <div class="text-center mb-5">
        <h2 class="section-title">Major <span class="kohli">Facilities</span></h2>
      </div>

      <div class="row">

        <div class="col-md-3 mb-4">
          <div class="major-card h-100">
            <h3>15+</h3>
            <p>Research Labs</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="major-card h-100">
            <h3>4+</h3>
            <p>Centers of Excellence</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="major-card h-100">
            <h3>40+</h3>
            <p>Startups Supported</p>
          </div>
        </div>

        <div class="col-md-3 mb-4">
          <div class="major-card h-100">
            <h3>24/7</h3>
            <p>Access & Support</p>
          </div>
        </div>

      </div>

    </div>
  </section>


  <br class="hide-on-mobile">
  <!--footer-->
  <!--footer-->
  <?php include 'footer.php'; ?>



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
