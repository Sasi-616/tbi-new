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
          <li class="nav-item">
            <a class="nav-link" href="csr.php">CSR</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="amenities.php">Facilities</a>
          </li>
          <li class="nav-item active">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="bg-light pb-5 pt-4 mt-2">
    <!--contact form-->
    <!--contact form-->
    <div class="container py-5">
      <!-- Set g-0 to remove gap -->
      <div class="row ">

        <!-- Left Column -->
        <div class="col-md-5 mb-4">
          <p class="touch-kicker">Get In Touch</p>
          <h2 class="touch-title mb-3">Ignite <span class="kohli">Innovation</span> at Vignan <span
              class="kohli">TBI</span></h2>
          <p class="touch-desc" align="justify">
            We don’t just support startups—we empower visionaries.
            Vignan TBI is where bold ideas take shape, technologies evolve,
            and entrepreneurs thrive. Whether you’re launching your first prototype
            or scaling your impact, your journey to success begins right here.
          </p>

          <!-- Image below text -->
          <img src="logos/img29.png" alt="Vignan TBI Innovation" class="img-fluid  mt-2 touch-img">
        </div>


        <!-- Right Column -->
        <div class="col-md-7">
          <form class="contact-form  rounded-4" onsubmit="sendToWhatsApp(event)">
            <div class="row gy-4">
              <div class="col-md-6">
                <label>Fullname*</label>
                <input type="text" id="fullname" placeholder="Enter Your Full Name" required>
              </div>
              <div class="col-md-6 mb-4">
                <label>Email*</label>
                <input type="email" id="email" placeholder="Enter Your Email Address" required>
              </div>
              <div class="col-md-6 mb-4">
                <label>Phone*</label>
                <input type="text" id="phone" placeholder="Enter Your Phone Number" required>
              </div>
              <div class="col-md-6">
                <label>Company</label>
                <input type="text" id="company" placeholder="Enter Your Company Name">
              </div>
              <div class="col-12 mb-4">
                <label>Message</label>
                <textarea id="message" placeholder="Enter Your Message" rows="4"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="send-btn">Send Now</button>
              </div>
            </div>
          </form>
        </div>

      </div>
    </div>


    <script>
      function sendToWhatsApp(event) {
        event.preventDefault();

        let name = document.getElementById("fullname").value;
        let email = document.getElementById("email").value;
        let company = document.getElementById("company").value;
        let phone = document.getElementById("phone").value;
        let message = document.getElementById("message").value;

        let whatsappMessage =
          `Hi, I want to connect with Vignan TBI.

Name: ${name}
Email: ${email}
Company: ${company}
Phone: ${phone}
Message: ${message}`;

        let whatsappURL = "https://wa.me/918500897550?text=" + encodeURIComponent(whatsappMessage);

        window.open(whatsappURL, "_blank");
      }
    </script>


    <!--contact cards-->
    <!--contact cards-->
    <div class="container py-5">
      <div class="row g-4" style="row-gap: 30px;">

        <!-- Card 1 -->
        <div class="col-lg-3 col-sm-6 ">
          <div class="campus-card h-100 card3">
            <img src="logos/img30.png" alt="Chat Icon" class="campus-icon ">
            <h5 class="campus-title">Chat With Incubation Team</h5>
            <p class="campus-desc">Let’s explore how we can support your startup journey.</p>
            <p class="campus-contact">incubation@vignantbi.com</p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-3 col-sm-6 ">
          <div class="campus-card h-100 card1">
            <img src="logos/img31.png" alt="Location Icon" class="campus-icon">
            <h5 class="campus-title">Visit Our Campus</h5>
            <p class="campus-desc">Stop by and experience the innovation hub firsthand at Vignan TBI.</p>
            <a href="https://www.google.com/maps/dir//VIGNAN+Technology+Business+Incubator+(Vignan+TBI),+Vignan+University,+Vadlamudi,+Andhra+Pradesh+522213/@17.7504256,83.2241664,14z/data=!4m8!4m7!1m0!1m5!1m1!1s0x3a4a094bffffffff:0xfe2beb57cd88cdcb!2m2!1d80.550322!2d16.2326676?entry=ttu&g_ep=EgoyMDI2MDUwNi4wIKXMDSoASAFQAw%3D%3D"
              target="_blank">
              <p class="campus-contacts">View Location on Map</p>
            </a>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-3 col-sm-6 ">
          <div class="campus-card h-100 card2">
            <img src="logos/img32.png" alt="Support Icon" class="campus-icon">
            <h5 class="campus-title">Need Technical Support?</h5>
            <p class="campus-desc">Have questions or need help? We’re just an email away.</p>
            <p class="campus-contact">support@vignantbi.com</p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-lg-3 col-sm-6 ">
          <div class="campus-card h-100 card4">
            <img src="logos/img33.png" alt="Phone Icon" class="campus-icon">
            <h5 class="campus-title">Call Us Anytime</h5>
            <p class="campus-desc">Speak to our team for quick assistance or guidance.</p>
            <p class="campus-contacts"> +91 85008 97550</p>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- How to Reach Section new section-->
  <section id="howtoreach" class="how-reach-section py-5">
    <div class="container">

      <!-- Heading -->
      <div class="text-center mb-5">
        <p class="touch-kicker">Visit Vignan TBI</p>
        <h2 class="touch-title">
          How to Reach <span class="kohli">Vignan TBI</span>
        </h2>
        <p class="text-muted">
          Travel guidance for startup founders, mentors, investors, and visitors.
        </p>
      </div>

      <div class="row">

        <!-- Airport -->
        <div class="col-md-4 mb-4">
          <div class="visit-card h-100">
            <i class="fas fa-plane-departure fa-2x mb-3"></i>
            <h5>By Air</h5>
            <p>
              Vijayawada Airport is the nearest airport.
              You can hire a cab directly to Vignan University & Vignan TBI.
            </p>
            <p><strong>Travel Time:</strong> Approx. 1.5 Hours</p>
          </div>
        </div>

        <!-- Train -->
        <div class="col-md-4 mb-4">
          <div class="visit-card h-100">
            <i class="fas fa-train fa-2x mb-3"></i>
            <h5>By Train</h5>
            <p>
              <strong>Tenali:</strong> ~10 km<br>
              <strong>Guntur:</strong> ~25 km<br>
              <strong>Vijayawada:</strong> ~45 km
            </p>
            <p>
              Taxis and autos are available from all stations.
            </p>
          </div>
        </div>

        <!-- Bus -->
        <div class="col-md-4 mb-4">
          <div class="visit-card h-100">
            <i class="fas fa-bus fa-2x mb-3"></i>
            <h5>By Bus</h5>
            <p>
              From Tenali, ask for <strong>Vadlamudi Stop</strong>.
              Board buses heading towards Guntur.
            </p>
            <p>
              Ask the conductor for Vignan University stop.
            </p>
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
