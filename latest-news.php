<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
    integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  <title>Latest News | Vignan Incubation Center</title>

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



  <?php include 'topbar.php'; ?>

  <nav class="navbar navbar-expand-lg navbar-light bg-white custom-navbar">
    <div class="container py-2" style="max-width: 1300px;">
      <div class="d-flex align-items-center">
        <a href="index.php">
        <img src="images/logo1.png" alt="Vignan TBI Logo" class="nav-logo mr-2 ml-3">
    </a>
        <img src="images/logo2.png" alt="Logo 2" class="logo-small mx-2">
        <img src="images/logo3.png" alt="Logo 3" class="logo-large ml-2">
      </div>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="services.php">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="startups.php">Startups</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="events.php">Events</a>
          </li>
          <!-- <li class="nav-item active">
            <a class="nav-link" href="latest-news.php">Latest News</a>
          </li> -->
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

  <section class="latest-news-hero py-5">
    <div class="container py-4" style="max-width: 1300px;">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-1" style="color:#d11d5d; font-weight:600;">Vignan TBI Updates</p>
          <h1 class="latest-news-title">Latest <span class="kohli">News</span></h1>
        </div>
        <div class="col-md-6">
          <p class="latest-news-intro" align="justify">
            Stay updated with incubation calls, funding opportunities, startup announcements, workshops, and ecosystem
            updates from Vignan Technology Business Incubator.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="latest-news-list py-5">
    <div class="container" style="max-width: 1300px;">
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Incubation</span>
            <h5>Call for Incubation Applications</h5>
            <p>Founders and student innovators can apply for incubation support, mentoring, workspace access, and startup guidance.</p>
            <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20know%20more%20about%20incubation%20applications"
              target="_blank" class="btn btn-outline" rel="noopener">Enquire on WhatsApp</a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Funding</span>
            <h5>Funding Support for Startups</h5>
            <p>Eligible startups can connect with Vignan TBI for investor introductions, grant guidance, and pitch preparation.</p>
            <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20know%20more%20about%20funding%20support"
              target="_blank" class="btn btn-outline" rel="noopener">Enquire on WhatsApp</a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Careers</span>
            <h5>Startup Jobs and Internship Updates</h5>
            <p>Students and professionals can follow Vignan TBI updates for startup jobs, internships, and ecosystem opportunities.</p>
            <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20receive%20startup%20jobs%20and%20internship%20updates"
              target="_blank" class="btn btn-outline" rel="noopener">Join Updates</a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Events</span>
            <h5>Upcoming Startup Events</h5>
            <p>Explore workshops, pitch practice sessions, investor connects, and innovation programs hosted by Vignan TBI.</p>
            <a href="events.php" class="btn btn-outline">View Events</a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Mentorship</span>
            <h5>Mentor Connect Sessions</h5>
            <p>Startup teams can meet domain experts for business model feedback, market validation, and product direction.</p>
            <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20know%20more%20about%20mentor%20connect%20sessions"
              target="_blank" class="btn btn-outline" rel="noopener">Enquire on WhatsApp</a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="latest-news-card h-100">
            <span class="latest-news-tag">Updates</span>
            <h5>Get Vignan TBI WhatsApp Alerts</h5>
            <p>Receive timely updates about programs, funding calls, events, startup opportunities, and ecosystem news.</p>
            <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20receive%20updates%20from%20Vignan%20TBI"
              target="_blank" class="btn btn-outline" rel="noopener">Join WhatsApp</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script>
    AOS.init({
      duration: 900,
      easing: "ease-in-out",
    });
  </script>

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
