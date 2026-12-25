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
          <li class="nav-item dropdown active">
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


  <!--Our Services-->
  <!--Our Services-->
  <div class="container service-page my-5" data-aos="fade-up">
    <!-- First Row -->
    <div class="row" >
      <div class="col-md-6" data-aos="fade-right" data-aos-delay="100">
        <h3 class="text">Beyond Space - <br>Fuel for <span class="kohli">Startup Growth</span></h3>
      </div>
      <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
        <p align="justify">
          At Vignan TBI, we do more than provide infrastructure — we fuel your entire startup journey. From expert
          mentoring to investor access and legal support, our additional services are designed to turn your vision into
          a scalable, investor-ready venture.
        </p>
      </div>
    </div>

    <!-- Cards Row -->
    <div class="row mt-3 mt-mb-5" style="row-gap: 20px;">
      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="service-card">
          <img src="images/img87.jpg" alt="Funding Support">
          <div class="service-content">
            <h5>Funding Support & Pitch Readiness</h5>
            <p align="justify">Receive hands-on support for preparing investor-ready decks, business models, and funding
              strategies to make your big break.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="service-card">
          <img src="images/img48.png" alt="Investor Connect">
          <div class="service-content">
            <h5>Investor Connect Programs</h5>
            <p align="justify">Pitch your ideas to angel investors, VCs, and funding bodies through our exclusive demo
              days, networking meets, and pitch events.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="service-card">
          <img src="images/img50.jpg" alt="Mentoring">
          <div class="service-content">
            <h5>Mentoring & Startup Coaching</h5>
            <p align="justify">Get personal guidance from industry experts, successful founders, and technical mentors
              who’ve been where you want to go.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
        <div class="service-card">
          <img src="images/img49.png" alt="Legal Assistance">
          <div class="service-content">
            <h5>Legal & IP Assistance</h5>
            <p align="justify">Navigate the legal maze with ease — from company registration to protecting your
              intellectual property through patents and trademarks.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Container End -->


  <!--our services in page-->
  <!--our services in page-->
  <div class="container my-2 " data-aos="fade-up">
    <!-- Section Heading -->
    <div class="text-center mb-5" data-aos="fade-up" data-aos-delay="100">
      <h2 class="section-title">Services</h2>
      <h5 class="section-subtitles">
        Empowering <span class="kohli">Innovation</span>, One
        <br class="hide-on-mobile">Service at a Time
      </h5>
      <p class="section-description mt-3">
        We provide an innovative environment designed to inspire collaboration and productivity.
        Our coworking spaces are equipped with everything you need to fuel your creativity.
      </p>
    </div>

    <!-- Card Section -->
    <div class="row">
      <!-- Card 1 -->
      <div class="col-md-6" data-aos="fade-right" data-aos-delay="200">
        <div class="position-relative lab-card">
          <img src="images/img51.jpg" class="img-fluid" alt="Prototyping Lab">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon1.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Co-working Space</h5>
            <p class="card-text">Unleash your ideas in our dynamic and flexible co-working environment designed to spark
              creativity and encourage collaboration among innovators.</p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
        <div class="position-relative lab-card">
          <img src="images/img52.jpg" class="img-fluid" alt="Testing Infra">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon2.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Conference Rooms</h5>
            <p class="card-text">Host impactful meetings, workshops, and brainstorming sessions in our fully equipped
              conference rooms with high-definition projectors and seamless connectivity.</p>
          </div>
        </div>
      </div>

      <!-- Card 1 -->
      <div class="col-md-6" data-aos="fade-right" data-aos-delay="200">
        <div class="position-relative lab-card">
          <img src="images/img53.jpg" class="img-fluid" alt="Prototyping Lab">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon3.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Shared Office Infrastructure</h5>
            <p class="card-text">
              Access modern office facilities — from high-speed internet to printers and private cabins — everything you
              need to run your startup efficiently and good.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
        <div class="position-relative lab-card">
          <img src="images/img54.jpg" class="img-fluid" alt="Testing Infra">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon4.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Library and Learning Resources</h5>
            <p class="card-text">
              Empower your mind with a rich collection of books, journals, and digital content focused on
              entrepreneurship, technology, and business growth.
            </p>
          </div>
        </div>
      </div>

      
      <!-- Card 1 -->
      <div class="col-md-6" data-aos="fade-right" data-aos-delay="200">
        <div class="position-relative lab-card">
          <img src="images/img55.png" class="img-fluid" alt="Prototyping Lab">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon5.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Prototyping Laboratory</h5>
            <p class="card-text">
              Bring your ideas to life! Our well-equipped prototyping lab enables rapid development and testing of
              hardware, IoT, and electronic products.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6" data-aos="fade-left" data-aos-delay="300">
        <div class="position-relative lab-card">
          <img src="images/img56.jpg" class="img-fluid" alt="Testing Infra">
          <div class="card-overlay">
            <div class="icon-wrapper">
              <div class="icon-circle">
                <img src="logos/icon6.png" alt="Icon">
              </div>
            </div>
            <h5 class="card-title">Testing Infrastructure</h5>
            <p class="card-text">
              Ensure your product’s quality and reliability with access to testing tools, equipment, and guidance to
              validate designs before scaling.
            </p>
          </div>
        </div>
      </div>
    
    </div>
  </div>

 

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