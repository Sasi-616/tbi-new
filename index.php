<?php require_once 'events-data.php'; ?>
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


  <!--stylesheet-->
  <link href="css/style.css" rel="stylesheet">

  
    <!--LINKS-->
    <!-- <link href="links/bootstrap.min.css" rel="stylesheet">
    <link href="links/bootstrap-icons.css" rel="stylesheet">
    <link href="links/css2.css" rel="stylesheet">
    <link href="links/aos.css" rel="stylesheet">
    <link href="links/all.min.css" rel="stylesheet">
    <script src="links/aos.js"></script>
    <script src="links/bootstrap.bundle.min.js"></script>
    <script src="links/jquery-3.5.1.slim.min.js"></script> -->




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
  <nav class="navbar navbar-expand-xl navbar-light bg-white custom-navbar">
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
          <li class="nav-item active">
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
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <br class="d-none d-md-block">
  <!--Banner-->
  <!--Banner-->
  <div class="section-wrapper">
    <section class="container-fluid banner py-5 high">
      <img src="images/img3.png" class="overlap-image" alt="Decorative Overlap Image">
      <div class="row">
        <!-- Left Column -->
        <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
          <!-- Heading -->
          <div class="row mb-4">
            <div class="col-2"></div>
            <div class="col-10">
              <h1 class="fw-bold" data-aos="fade-left" data-aos-duration="1500">
                Ignite Innovation, Build the <span class="text-highlight">Future</span>
              </h1>
            </div>
          </div>

          <!-- Content Row -->
          <div class="row">
            <!-- Left Sub-Column (Image) -->
            <div class="col-md-6 mb-4" data-aos="fade-right" data-aos-duration="1000">
              <img src="images/img1.jpg" class="img-fluid left-col-image" alt="Working Team">
            </div>

            <!-- Right Sub-Column (Text + Card) -->
            <div class="col-md-6 reduced-width mx-auto" data-aos="fade-left" data-aos-duration="1000">
              <p class="text-muted" align="justify" data-aos="fade-up" data-aos-duration="1000">
                Vignan TBI is a launchpad for startups, entrepreneurs, and visionaries.
                With cutting-edge resources, expert mentorship, and a thriving community, we empower
                you to transform ideas into successful ventures. Join us and turn your vision into reality!
              </p>

              <!-- Card -->
              <div class="info-card p-3 mt-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                <div class="info-sub-card">
                  <div class="avatars d-flex">
                    <img src="images/img4.png" class="rounded-circle avatar" alt="">
                    <img src="images/img5.png" class="rounded-circle avatar" alt="">
                    <img src="images/img6.png" class="rounded-circle avatar" alt="">
                    <img src="images/img7.png" class="rounded-circle avatar" alt="">
                  </div>
                  <div class="text-white job ms-3">
                    <strong class="job-count">5Cr+</strong><br>
                    <small class="job-text">Funds Raised</small>
                  </div>
                </div>
                <div class="text-white mt-3">
                  <h3 class="mb-0 startup-count">40+</h3>
                  <p class="mb-0 startup-text">Incubated Startups</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column Image -->
        <div class="col-md-4 d-flex flex-column align-items-left" data-aos="fade-left" data-aos-duration="1000">
          <img src="images/img2.jpg" class="img-fluid right-col-image" alt="Workspace">
          <a href="https://api.whatsapp.com/send/?phone=918500897550&text=Hi+I+want+to+apply+for+Incubation+at+Vignan+TBI&type=phone_number&app_absent=0" class="explore-btn mt-4" data-aos="fade-up" data-aos-delay="100"
            data-aos-duration="1000">
            Incubate with Vignan TBI <i class="ml-1">&#8594;</i>
          </a>
        </div>
      </div>

      <!-- Bottom Section -->
      <div class="row mt-5" data-aos="fade-up" data-aos-duration="1000">
        <div class="col-xl-8 col-lg-10">
          <div class="row">
            <div class="col-2"></div>
            <div class="col-10 about-heading virat">
              <p class="text-uppercase">About Vignan TBI</p>
              <h2>
                <span class="kohli">Empowering</span> Startups and Innovators to
                <span class="kohli">Succeed</span>
              </h2>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>


  <!--Mobile banner-->
  <!--Mobile banner-->
  <div class="mobile-banner">
    <!-- Half Background from Bottom -->
    <div class="half-bg position-absolute"></div>

    <div class="content">
      <h1 class="mobile-heading">
        Ignite Innovation, Build the <span class="text-highlight">Future</span>
      </h1>
      <p class="mobile-paragraph">
        Vignan TBI is a launchpad for startups, entrepreneurs, and visionaries. With cutting-edge resources, expert
        mentorship, and a thriving community, we empower you to transform ideas into successful ventures.
      </p>
      <a href="https://api.whatsapp.com/send/?phone=918500897550&text=Hi+I+want+to+apply+for+Incubation+at+Vignan+TBI&type=phone_number&app_absent=0" class="explore-btn">
        Incubate with Vignan TBI &#8594;
      </a>
      <img src="images/img2.png" alt="Workspace" class="mobile-image">
    </div>

    <div class="mobile-bottom-section">
      <p class="text-uppercase">About Vignan TBI</p>
      <h2>
        <span class="kohli">Empowering</span> Startups and Innovators to
        <span class="kohli">Succeed</span>
      </h2>
    </div>
  </div>

  <!--marquee section-->
  <!--marquee section-->
  <div class="container-fluid py-3 bg-light news-section">
    <div class="row align-items-center ">
      <div class="col-2 text-center news-button-wrapper">
        <a href="latest-news.php" class="btn btn-danger font-weight-bold px-4 py-2 rounded-pill">Latest News</a>
      </div>
      <div class="col-10 overflow-hidden">
        <div class="marquee">
          <span>Call for Incubation &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Call for Jobs &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Call for Funding &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>AI Startup Raises $10M Funding &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>New AI Trends Transforming Industries &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Government Grants for Tech Startups &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Upcoming AI Conferences 2025 &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>WhatsApp Alerts &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <!-- Repeat for smooth looping -->
          <span>Call for Incubation &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Call for Jobs &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Call for Funding &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>AI Startup Raises $10M Funding &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>New AI Trends Transforming Industries &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Government Grants for Tech Startups &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>Upcoming AI Conferences 2025 &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
          <span>WhatsApp Alerts &nbsp;&nbsp;&bull;&nbsp;&nbsp;</span>
        </div>
      </div>
    </div>
  </div>


  <br><br>


  <!--About Section-->
  <!--About Section-->
  <section class="container-fluid path py-5">
    <div class="row align-items-center">
      <!-- Left Column (Image) -->
      <div class="col-md-5 mb-4 about-image" data-aos="fade-right" data-aos-duration="1000">
        <img src="images/img8.jpg" class="img-fluid" alt="About Vignan TBI">
      </div>

      <!-- Right Column (Text Content + Cards) -->
      <div class="col-md-6">
        <!-- Text Block -->
        <div class="row mb-4" data-aos="fade-left" data-aos-duration="1000">
          <div class="col-12">
            <p align="justify">
              Vignan TBI is where startups grow, ideas take shape, and innovation flourishes.
              Our ecosystem is built to support entrepreneurs, providing mentorship, resources, and a collaborative
              environment to scale businesses. Whether you're a budding founder or an established startup,
              you'll find the perfect space to innovate, connect, and succeed. Join a community that fosters growth,
              creativity, and groundbreaking ventures.
            </p>
            <a href="about.php" class="btn text-white px-4 py-2"
              style="background: linear-gradient(to right, #FF5757, #8C52FF); border-radius: 25px;">
              Learn About Us
            </a>
          </div>
        </div>

        <!-- First Card Row -->
        <div class="row mb-2">
          <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="p-4 work-card">
              <p class="mb-1 work-heading">Startups Incubated</p>
              <p class="mb-2">Turning ideas into successful ventures.</p>
              <h3 class="fw-bold">40+</h3>
            </div>
          </div>
          <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
            <div class="p-4 work-card">
              <p class="mb-1 work-heading">Startups Pre-Incubation</p>
              <p class="mb-2">Nurturing innovations for growth.</p>
              <h3 class="fw-bold">93+</h3>
            </div>
          </div>
        </div>

        <!-- Second Card Row -->
        <div class="row">
          <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
            <div class="p-4 work-card">
              <p class="mb-1 work-heading">Seed Fund Deployed</p>
              <p class="mb-2">Empowering startups with financial support.</p>
              <h3 class="fw-bold">60L+</h3>
            </div>
          </div>
          <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
            <div class="p-4 work-card">
              <p class="mb-1 work-heading">Expert Mentors</p>
              <p class="mb-2">Guiding entrepreneurs toward success.</p>
              <h3 class="fw-bold">15+</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Location Advantage Section -->
  <section class="bg-light container-fluid py-5">
    <div class="container facility-section">

      <!-- Heading -->
      <div class="text-center mb-5">
        <p class="facility-label">Strategic Ecosystem</p>
        <h3 class="facility-heading"> Our<span class="kohli"> Locational Advantage</span></h3>
        <p class="text-muted">
          Positioned in the innovation corridor of Guntur, Vijayawada, and Amaravati.
        </p>
      </div>

      <div class="row align-items-center">

        <!-- Left Content -->
        <div class="col-lg-6">

          <div class="location-item mb-1">
            <i class="fas fa-seedling location-icon"></i>
            <div>
              <!-- <h5 class="kohli">Agri-Rich Region</h5> -->
              <p class="facility-label">Strategic Ecosystem</p>
              <p>
                Surrounded by strong agricultural ecosystems in chilli,
                turmeric, rice, and allied sectors.
              </p>
            </div>
          </div>


          <div class="location-item mb-1">
            <i class="fas fa-graduation-cap location-icon"></i>
            <div>
              <p class="facility-label">Educational Hub</p>
              <p>
                Access to students, researchers, academic experts,
                and innovation-driven talent.
              </p>
            </div>
          </div>

          <div class="location-item mb-1">
            <i class="fas fa-hospital location-icon"></i>
            <div>
              <p class="facility-label">Medical Hub</p>
              <p>
                Close to healthcare institutions, medical research,
                diagnostics, and biotech opportunities.
              </p>
            </div>
          </div>

        </div>

        <!-- Right Stats -->
        <div class="col-lg-6">
          <div class="row">

            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card1 text-center justify-content-center p-4">
                <h5>Guntur</h5>
                <p class="mb-0">Agri & <br>Education</p>
              </div>
            </div>

            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card2 text-center p-4">
                <h5>Vijayawada</h5>
                <p class="mb-0">Trade & Transport</p>
              </div>
            </div>

            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card4 text-center p-4">
                <h5>Amaravati</h5>
                <p class="mb-0">Capital Region</p>
              </div>
            </div>


            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card1 p-4 text-center">
                <h5>3+</h5>
                <p class="mb-0">Major Growth Cities</p>
              </div>
            </div>

            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card2 p-4 text-center">
                <h5>15000+</h5>
                <p class="mb-0">Student Talent Pool</p>
              </div>
            </div>

            <div class="col-md-4 mb-3 px-1">
              <div class="facility-card card1 p-4 text-center">
                <h5>60+</h5>
                <p class="mb-0">Academic Programs</p>
              </div>
            </div>

          </div>
        </div>


      </div>

    </div>
  </section>

  <!--Services section-->
  <!--Services section-->
  <section class="container-fluid bg-white py-5">
    <div class="container custom-container py-5">
      <div class="row">

        <!-- First Column with 4 Cards -->
        <div class="col-lg-4 col-md-12 first-col" data-aos="fade-right" data-aos-duration="1000">
          <div class="card-grid">
            <div class="card card1" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
              <div class="icon">
                <img src="images/img10.png" alt="Fund Raising Icon" />
              </div>
              <h5>Fund Raising Support</h5>
              <p>Access the right funding opportunities to scale your startup.</p>
            </div>
            <div class="card card2" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
              <div class="icon">
                <img src="images/img11.png" alt="Fund Raising Icon" />
              </div>
              <h5>Market Connect Support</h5>
              <p>Expand your reach with strategic global market connections.</p>
            </div>
            <div class="card card3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
              <div class="icon">
                <img src="images/img12.png" alt="Fund Raising Icon" />
              </div>
              <h5>Investor Connect</h5>
              <p>Get direct access to a network of many angel investors.</p>
            </div>
            <div class="card card4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
              <div class="icon">
                <img src="images/img13.png" alt="Fund Raising Icon" />
              </div>
              <h5>Mentorship Program</h5>
              <p>Learn from industry experts and experienced entrepreneurs.</p>
            </div>
          </div>
        </div>

        <!-- Second Column with text + button -->
        <div class="col-lg-4  col-md-6 second-col" data-aos="fade-up" data-aos-duration="1000">
          <p class="services-label">SERVICES</p>
          <h2 class="services-heading">Accelerate Your <span class="kohli">Startup Journey</span></h2>
          <p class="services-text">
            We offer a thriving ecosystem designed to support innovation, collaboration, and growth. Vignan TBI provides
            the resources, mentorship, and funding you need to turn your vision into reality.
          </p>
          <a href="services.php" class="btn btn-explore">Explore More</a>
        </div>

        <!-- Third Column with image -->
        <div class="col-lg-4  col-md-6 third-col" data-aos="fade-left" data-aos-duration="1000">
          <img src="images/img14.jpg" alt="Services Image" class="img-fluid">
        </div>

      </div>
    </div>
  </section>



  <!--logos marquee-->
  <!--logos marquee-->
  <section class="partnerships-section bg-light py-5">
    <div class="container custom-container">
      <!-- Center Heading -->
      <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="1000">
        <h3 class="fw-bold section-title">Our Partnerships & Collaborations</h3>
      </div>

      <!-- Logo Marquee -->
      <div class="logo-marquee-wrapper">
        <div class="logo-marquee">
          <!-- Repeat logos as needed -->
          <img src="logos/img1.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img2.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img3.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img4.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img5.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img6.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img7.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img8.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img9.png" alt="Partner Logo" class="partner-logo">

          <img src="logos/img51.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img52.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img53.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img54.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img55.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img56.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img57.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img58.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img59.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img60.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img61.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img62.png" alt="Partner Logo" class="partner-logo">



          <!-- Repeat again to make it loop smoothly -->
          <img src="logos/img1.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img2.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img3.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img4.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img5.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img6.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img7.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img8.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img9.png" alt="Partner Logo" class="partner-logo">

          <img src="logos/img51.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img52.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img53.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img54.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img55.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img56.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img57.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img58.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img59.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img60.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img61.png" alt="Partner Logo" class="partner-logo">
          <img src="logos/img62.png" alt="Partner Logo" class="partner-logo">
        </div>
      </div>
    </div>
  </section>


  <!--events section-->
  <!--events section-->
  <!-- <div class="container events py-5">
    <div class="row align-items-center mb-5">
      <div class="col-md-5" data-aos="fade-right" data-aos-duration="1000">
        <p class="text-uppercase text-muted mb-1">Upcoming Events</p>
        <h2 class="event-heading">Where <span class="kohli"> Innovation </span>Meets <span
            class="kohlis">Opportunity</span></h2>
      </div>
      <div class="col-md-2"></div>
      <div class="col-md-5" data-aos="fade-left" data-aos-duration="1000">
        <p>
          Vignan TBI is a hub for groundbreaking ideas, networking, and startup success. We host exclusive events,
          workshops, and investor meetups to empower entrepreneurs. Join us and be part of a thriving ecosystem that
          fuels growth and innovation.
        </p>
      </div>
    </div>

    <div class="row">
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <div class="event-card h-100">
          <img src="images/img17.png" alt="Investor Meetup" class="img-fluid mb-3 rounded">
          <h5 class="event-subheading">Investor Meetup</h5>
          <p class="mb-3">Exclusive networking events where startups get the opportunity to present their business ideas
            to angel investors, venture capitalists, and funding organizations.</p>
          <div class="event-datetime mb-3">
            <span><strong>Date:</strong> 25/03/2025</span>
            <span><strong>Time:</strong> 10:00 AM</span>
          </div>
          <a href="#" class="event-register-text">Register Now</a>
        </div>
      </div>

      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <div class="event-card h-100">
          <img src="images/img15.png" alt="Industry Workshops" class="img-fluid mb-3 rounded">
          <h5 class="event-subheading">Industry Workshops</h5>
          <p class="mb-3">Deep-dive learning experiences conducted by domain experts in fields such as AI, fintech,
            healthcare, and blockchain, helping startups stay ahead of industry.</p>
          <div class="event-datetime mb-3">
            <span><strong>Date:</strong> 25/03/2025</span>
            <span><strong>Time:</strong> 10:00 AM</span>
          </div>
          <a href="#" class="event-register-text">Register Now</a>
        </div>
      </div>

      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <div class="event-card h-100">
          <img src="images/img16.png" alt="Innovation Challenges" class="img-fluid mb-3 rounded">
          <h5 class="event-subheading">Innovation Challenges</h5>
          <p class="mb-3">Intensive coding and problem-solving competitions where developers, designers, and
            entrepreneurs collaborate to create innovative solutions.</p>
          <div class="event-datetime mb-3">
            <span><strong>Date:</strong> 25/03/2025</span>
            <span><strong>Time:</strong> 10:00 AM</span>
          </div>
          <a href="#" class="event-register-text">Register Now</a>
        </div>
      </div>
    </div>
  </div> -->
  <div class="container events py-5">

    <!-- Heading -->
    <div class="row align-items-center mb-3">
      <div class="col-md-5">
        <p class="text-uppercase text-muted mb-1">Upcoming Events</p>
        <h2 class="event-heading">
          Where <span class="kohli">Innovation</span> Meets Opportunity
        </h2>
      </div>
      <div class="col-md-2"></div>
      <div class="col-md-5">
        <p>
          Join our startup events, investor connects, workshops, and innovation showcases.
        </p>
        <a href="events.php" class=" mt-5">View All Events</a>
      </div>
    </div>

    <!-- Event Cards -->
    <div class="row">
      <?php foreach ($upcomingEvents2026 as $event): ?>
      <div class="col-md-4 mb-4 live-event" data-event-date="<?= htmlspecialchars($event['date_iso']) ?>">
        <div class="event-card h-100">
          <img src="<?= htmlspecialchars($event['image']) ?>" class="img-fluid mb-3 rounded" alt="<?= htmlspecialchars($event['alt']) ?>">
          <h5 class="event-subheading"><?= htmlspecialchars($event['title']) ?></h5>
          <p><?= htmlspecialchars($event['short_description']) ?></p>
          <div class="event-datetime mb-3">
            <span><strong>Date:</strong> <?= htmlspecialchars($event['date_display']) ?></span>
            <span><strong>Time:</strong> <?= htmlspecialchars($event['time']) ?></span>
          </div>
          <a href="<?= htmlspecialchars($event['whatsapp_url']) ?>" class="event-register-text" target="_blank" rel="noopener">Register Now</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      const events = document.querySelectorAll(".live-event");
      events.forEach(event => {
        const eventDate = new Date(event.dataset.eventDate);
        eventDate.setHours(0, 0, 0, 0);
        if (eventDate < today) {
          event.querySelectorAll(".event-register-text").forEach(button => {
            button.style.display = "none";
          });
        }
      });
    });
  </script>

  <!--Facility section-->
  <!--Facility section-->
  <section class="container-fluid bg-light facilities" data-aos="fade-up" data-aos-duration="1000">
    <div class="container facility-section">
      <div class="row">
        <!-- Left Column -->
        <div class="col-md-8">
          <!-- Heading Row -->
          <div class="row mb-4" data-aos="fade-right" data-aos-duration="1000">
            <div class="col-12">
              <p class="facility-label text-md-left text-center">Facilities</p>
              <h2 class="facility-heading">Empowering Startups with Cutting-Edge Resources</h2>
              <p class="facility-description">
                We provide a world-class incubation ecosystem, offering startups access to advanced infrastructure,
                expert mentorship, funding opportunities, and networking events to accelerate their growth.
              </p>
            </div>
          </div>

          <!-- First Row of Cards -->
          <div class="row mb-2">
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
              <div class="facility-card card1 p-4">
                <h5 class="facility-card-heading">State-of-the-Art Infrastructure</h5>
                <p class="facility-card-text">Access world-class facilities, including 4 Centers of Excellence, 15
                  Research Labs, Collaborative Spaces, and Innovation Suites.</p>
                <div class="facility-icon">
                  <img src="images/img18.png" alt="icon" />
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
              <div class="facility-card card2 p-4">
                <h5 class="facility-card-heading">24/7 Mentorship & Tech Support</h5>
                <p class="facility-card-text">Round-the-clock guidance from industry experts, ensuring startups receive
                  the support they need at every stage.</p>
                <div class="facility-icon">
                  <img src="images/img19.png" alt="icon" />
                </div>
              </div>
            </div>
          </div>

          <!-- Second Row of Cards -->
          <div class="row">
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
              <div class="facility-card card3 p-4">
                <h5 class="facility-card-heading">Seed Grants for Startups</h5>
                <p class="facility-card-text">Providing financial assistance to incubatees through seed grants, helping
                  them turn ideas into scalable businesses.</p>
                <div class="facility-icon">
                  <img src="images/img20.png" alt="icon" />
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
              <div class="facility-card card4 p-4">
                <h5 class="facility-card-heading">Investor Meetups</h5>
                <p class="facility-card-text">Exclusive events connecting startups with angel investors, venture
                  capitalists, and funding organizations.</p>
                <div class="facility-icon">
                  <img src="images/img21.png" alt="icon" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000">
          <img src="images/img9.jpg" alt="Facilities Image" class="img-fluid facility-img" />
        </div>
      </div>
    </div>
  </section>

  <br><br>

  <!-- Board members-->
  <!-- Board members
       <div class="container my-5" style="max-width:1300px;" data-aos="fade-up" data-aos-duration="1000">
      <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
        <div class="col-lg-7">
          <p class="section-subtitle mb-1">OUR TEAM</p>
          <h2 class="team-heading">Meet the Experts Behind Your Success</h2>
        </div>
        <div class="col-lg-3"></div>
        <div class="col-lg-2 text-end" data-aos="fade-left" data-aos-duration="1000">
          <a href="#" class="explore-more-btn">Explore More</a>
        </div>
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
            <img src="images/img24.png" alt="Prof. P. Nagabhushan" class="img-fluid mb-3" />
            <h5 class="team-name fw-bold">Prof. P. Nagabhushan</h5>
            <p class="team-role mb-0">Vice-Chancellor</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
          <div class="team-card gradient4 p-3 text-left">
            <img src="images/img25.png" alt="Dr. M. S. Raghunathan" class="img-fluid mb-3" />
            <h5 class="team-name fw-bold">Dr. M. S. Raghunathan</h5>
            <p class="team-role mb-0">Registrar</p>
          </div>
        </div>
      </div>
    </div> -->

 <!--video section-->
 <div class="container custom-container my-5">
    <div class="row align-items-center">

        <!-- Left Column (Heading) -->
        <div class="col-md-5">
            <h3 class="facility-heading">
                Discover How <span class="kohli">Vignan TBI</span> is Fueling
                <span class="kohlis">Innovation & Startups</span>
            </h3>

            <p class="video-description">
                Watch this short video to learn how Vignan's Technology Business
                Incubator is empowering entrepreneurs and nurturing groundbreaking ideas.
            </p>
        </div>

        <!-- Right Column (YouTube Video) -->
        <div class="col-md-7">
            <div class="video-wrapper">
                <iframe
                    src="https://www.youtube.com/embed/4SCPVAYIRIM?start=3&rel=0&playsinline=1"
                    title="Vignan TBI - Innovation and Startups"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </div>

    </div>
</div>




  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!--footer-->
  <!--footer-->
  <?php include 'footer.php'; ?>

  <!-- Preloader JavaScript -->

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

   
<script src="https://www.youtube.com/iframe_api"></script>

<script>
    let player;

    function onYouTubeIframeAPIReady() {

        player = new YT.Player('youtubeVideo', {
            width: '100%',
            height: '400',

            videoId: '4SCPVAYIRIM',

            playerVars: {
                autoplay: 1,
                start: 3,
                controls: 1,
                mute: 1,
                playsinline: 1,
                rel: 0
            },

            events: {
                onReady: function(event) {
                    event.target.seekTo(3, true);
                    event.target.playVideo();
                }
            }
        });

    }
</script>



</body>

</html>
