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
                    <li class="nav-item active">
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

  <!--banner section-->
  <!--banner section-->
  <!-- Banner Section 
    <section class="about-banner">
    <div class="banner-content container">
        <h1>About Us</h1>
        <p class="relative">Home &nbsp; &gt; &nbsp; About Us</p>
    </div>
    </section>-->

  <!-- about section-->
  <!-- about section-->
  <section class="believe">
    <div class="container-fluid about-bg">
      <div class="container about-content">
        <div class="row">
          <div class="col-sm-8">
            <p>ABOUT Vignan TBI</p>
            <h2>Empowering Startups and Innovators to Succeed</h2>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!--about section vmg-->
  <!--about section vmg-->
  <section class="vmg-section">
    <div class="container-fluid">
      <div class="container vmg-container">
        <div class="row align-items-center">

          <!-- Left Column - Image -->
          <div class="col-md-6 text-center" data-aos="fade-right">
            <div class="vmg-image-wrapper">
              <img src="images/img28.jpg" alt="Meeting Room" class="img-fluid" />
              <div class="vmg-badge">
                <strong>40+</strong>
                <span>Startup’s Incubated</span>
              </div>
            </div>
          </div>

          <!-- Right Column - Card -->
          <div class="col-md-6">
            <div class="vmg-card" data-aos="fade-up">

              <!-- Vision -->
              <div class="vmg-block vision">
                <div class="vmg-icon">
                  <i class="fas fa-user-tie"></i>
                </div>
                <div class="vmg-text">
                  <h5>Our Vision</h5>
                  <p>To be a premier innovation hub that fosters entrepreneurship, empowers startups, and drives
                    economic growth through innovation.</p>
                </div>
              </div>

              <!-- Mission -->
              <div class="vmg-block mission">
                <div class="vmg-icon">
                  <i class="fas fa-bullseye"></i>
                </div>
                <div class="vmg-text">
                  <h5>Our Mission</h5>
                  <p>To support and nurture aspiring entrepreneurs by providing world-class infrastructure, mentoring,
                    funding access.</p>
                </div>
              </div>

              <!-- Goals -->
              <div class="vmg-block goals">
                <div class="vmg-icon">
                  <i class="fas fa-rocket"></i>
                </div>
                <div class="vmg-text">
                  <h5>Our Goals</h5>
                  <p>Incubate 100+ startups over the next 5 years across key domains such as AgriTech, HealthTech,
                    EduTech, AI/ML, and CleanTech.</p>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>
  </section>



  <!-- University Ecosystem Section new section -->
  <section class="university-ecosystem py-5">
    <div class="container" style="max-width:1300px;">
      <div class="row align-items-center">

        <!-- Left Content -->
        <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-right">
          <p class="facility-label text-center text-md-left">Powered by Academic Excellence</p>
          <h2 class="facility-heading">Innovation<span class="kohli"> Backed</span> by a Strong <span
              class="kohlis">Academic Ecosystem</span></h2>
          <p class="mb-4 facility-description">
            Lara Green TBI operates within the vibrant ecosystem of Vignan University,
            creating a strong foundation for innovation, research, and entrepreneurship.
          </p>

          <div class="row work-card1 bg-light mb-4 ">
            <div class="col-md-4 text-center mb-3">
              <h3>15,000+</h3>
              <p>Students on Campus</p>
            </div>

            <div class="col-md-4 text-center mb-3">
              <h3>700+</h3>
              <p>Faculty Members</p>
            </div>

            <div class="col-md-4 text-center mb-3">
              <h3>60+</h3>
              <p>Academic Programs</p>
            </div>
          </div>

          <p class="facility-description">
            The university offers multidisciplinary programs in Agriculture, Pharmacy,
            Biotechnology, Food Technology, Textile Technology, Biomedical Engineering,
            and many more innovation-driven domains.
          </p>
          <a href="https://vignan.ac.in" class="btn text-white px-4 py-2 d-table mx-auto ml-md-0 mr-md-auto"
            style="background: linear-gradient(to right, #FF5757, #8C52FF); border-radius: 25px;">
            Know More About University
          </a>
        </div>

        <!-- Right Image -->
        <div class="col-lg-5 text-center" data-aos="fade-left">
          <img src="images/img71.jpg" class="img-fluid facility-imgs" alt="University Ecosystem">
        </div>

      </div>
    </div>
  </section>

  <br><br>
  <!--focus areas -->
  <!--focus areas -->
  <section class="container-fluid bg-light facilities" data-aos="fade-up" data-aos-duration="1000">
    <div class="container facility-section">
      <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
          <!-- Heading Row -->
          <div class="row mb-4" data-aos="fade-right" data-aos-duration="1000">
            <div class="col-12">
              <p class="facility-label text-center text-md-left">FOCUS AREAS</p>
              <h2 class="facility-heading">Empowering <span class="kohli">Innovation </span>in High-Impact <span
                  class="kohlis">Sectors</span></h2>
              <p class="facility-description">
                The energy sector is undergoing a major transformation both globally and within India. With a growing
                emphasis on clean and sustainable energy, there is a significant shift towards integrating new and
                renewable energy sources and adopting environmentally responsible solutions.
              </p>
            </div>
          </div>

          <!-- First Row of Cards -->
          <div class="row mb-2">
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
              <div class="facility-card card2 p-4">
                <h5 class="facility-card-heading">Agriculture and Allied Fields</h5>
                <p class="facility-card-text">Supporting AgriTech innovations that enhance productivity, sustainability,
                  and farmer livelihoods.</p>
                <div class="facility-icon">
                  <img src="images/img30.png" alt="icon" />
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
              <div class="facility-card card3 p-4">
                <h5 class="facility-card-heading">Biotechnology</h5>
                <p class="facility-card-text">Fostering biotech solutions in healthcare, agriculture, and environmental
                  management.</p>
                <div class="facility-icon">
                  <img src="images/img31.png" alt="icon" />
                </div>
              </div>
            </div>
          </div>
            
            

          <!-- Second Row of Cards -->
          <div class="row">
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
              <div class="facility-card card1 p-4">
                <h5 class="facility-card-heading">New and Renewable Energy</h5>
                <p class="facility-card-text">Promoting technologies in solar, wind, bio-energy, and hybrid systems for
                  a sustainable future.</p>
                <div class="facility-icon">
                  <img src="images/img29.png" alt="icon" />
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
              <div class="facility-card card4 p-4">
                <h5 class="facility-card-heading">Solid-Liquid Waste Management</h5>
                <p class="facility-card-text">Encouraging scalable innovations in waste treatment, recycling, and
                  sustainable disposal methods.</p>
                <div class="facility-icon">
                  <img src="images/img32.png" alt="icon" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4" data-aos="fade-left" data-aos-duration="1000">
          <img src="images/img33.jpg" alt="Facilities Image" class="img-fluid facility-imgs" />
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
  <!-- Board members-->
  <!-- Board members -->
  <div class="container my-5" style="max-width:1300px;" data-aos="fade-up" data-aos-duration="1000">
    <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
      <div class="col-lg-7">
        <p class=" mb-1">Meet the Experts Behind Your Success</p>
        <h2 class="team-heading"><span class="kohli"> GOVERNING </span>COUNCIL </h2>
      </div>
      <div class="col-lg-3"></div>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="team-card gradient1 p-3 text-left">
          <img src="images/img22.jpg" alt="Dr. Lavu Rathaiah" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Dr. Lavu Rathaiah</h5>
          <p class="team-role mb-0">Chairman</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img23.jpg" alt="Srikrishnadevarayalu Lavu" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Srikrishnadevarayalu Lavu</h5>
          <p class="team-role mb-0">Vice-Chairman</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <div class="team-card gradient3 p-3 text-left">
          <img src="images/img75.jpg" alt="DR. Krishna Kishore" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">DR. Krishna Kishore</h5>
          <p class="team-role mb-0">Vice-Chancellor</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
        <div class="team-card gradient4 p-3 text-left">
          <img src="images/img76.jpg" alt="DR. PMV Rao" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">DR. PMV Rao</h5>
          <p class="team-role mb-0">Registrar</p>
        </div>
      </div>
    </div>
  </div>


  <!--advisors-->
  <!--advisors-->

  <div class="container my-5" style="max-width:1300px;" data-aos="fade-up" data-aos-duration="1000">
    <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
      <div class="col-lg-7">
        <h2 class="team-heading">BOARD OF<span class="kohli">ADVISORS </span></h2>
      </div>
      <div class="col-lg-3"></div>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="team-card gradient1 p-3 text-left">
          <img src="images/img23.jpg" alt="Dr. Lavu Rathaiah" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Srikrishnadevarayalu Lavu</h5>
          <p class="team-role mb-0">Vice-Chairman</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img34.png" alt="Srikrishnadevarayalu Lavu" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Dr Bijay Kumar Sahu</h5>
          <p class="team-role mb-0">NRDC Patent Expert</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <div class="team-card gradient3 p-3 text-left">
          <img src="images/img35.png" alt="Dr Balareddy Bheemareddy" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Dr Balareddy Bheemareddy</h5>
          <p class="team-role mb-0">Provis Bio Labs</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
        <div class="team-card gradient4 p-3 text-left">
          <img src="images/img36.png" alt="Ashish Garde" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Ashish Garde</h5>
          <p class="team-role mb-0">Industry Association</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="team-card gradient1 p-3 text-left">
          <img src="images/img37.png" alt="Ashwathy Venugopal" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Ashwathy Venugopal</h5>
          <p class="team-role mb-0">Startup Ecosystem Expert</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img38.png" alt="Dayakar Pushkar" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Dayakar Pushkar</h5>
          <p class="team-role mb-0">Venture Capital Investor</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <div class="team-card gradient3 p-3 text-left">
          <img src="images/img39.png" alt="Ramakrishna" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold"> Dr Ramakrishna, CEO</h5>
          <p class="team-role mb-0">ASPIRE TBI - University of Hyderabad</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
        <div class="team-card gradient4 p-3 text-left">
          <img src="images/img40.png" alt="DST Representative" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">DST Representative</h5>
          <p class="team-role mb-0">DST, Scientist</p>
        </div>
      </div>
    </div>

  </div>

  <!-- investigation -->
  <!-- investigation -->


  <div class="container my-5" style="max-width:1300px;" data-aos="fade-up" data-aos-duration="1000">
    <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
      <div class="col-lg-7">
        <h2 class="team-heading"><span class="kohli">INVESTIGATION </span>TEAM </h2>
      </div>
      <div class="col-lg-3"></div>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="team-card gradient1 p-3 text-left">
          <img src="images/img41.jpg" alt="Prof. D. Vijaya Ramu" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Prof. D. Vijaya Ramu</h5>
          <p class="team-role mb-0">Principal Investigator</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img42.png" alt="Dr.B.Nageswara Rao" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Dr.B.Nageswara Rao</h5>
          <p class="team-role mb-0">Co-Principal Investigator</p>
        </div>
      </div>
    </div>
  </div>


  <!-- Management -->
  <!-- Management -->


  <div class="container my-5" style="max-width:1300px;" data-aos="fade-up" data-aos-duration="1000">
    <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
      <div class="col-lg-7">
        <h2 class="team-heading"><span class="kohli">MANAGEMENT</span> TEAM </h2>
      </div>
      <div class="col-lg-3"></div>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="team-card gradient1 p-3 text-left">
          <img src="images/img43.jpg" alt="Sandeep S" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Sandeep S</h5>
          <p class="team-role mb-0">CEO, (MBA, IIM Banglore)</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img44.jpg" alt="Abdul R Owaisi" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">Abdul R Owaisi</h5>
          <p class="team-role mb-0">Incubation Manager (MCA)</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img45.jpg" alt="A. Rose Evangiline" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">A.Rose Evangiline</h5>
          <p class="team-role mb-0">Incubation Associate</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="team-card gradient2 p-3 text-left">
          <img src="images/img46.jpg" alt="Dr.B.Nageswara Rao" class="img-fluid mb-3" />
          <h5 class="team-name fw-bold">K. Pavan Kumar</h5>
          <p class="team-role mb-0">Incubation Associate</p>
        </div>
      </div>
    </div>
  </div>



  <!--footer-->
  <!--footer-->
  <?php include 'footer.php'; ?>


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

</body>

</html>
