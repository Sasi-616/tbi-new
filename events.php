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

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!--stylesheet-->
  <link href="css/style.css" rel="stylesheet">

  <!-- siper js -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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
          <li class="nav-item active">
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

  <!--events page-->
  <!--events page-->
  <section class="bg-light">
  <div class="container spark">

    <!-- Heading Row -->
    <div class="row mb-4">
      <!-- Left Column -->
      <div class="col-md-6">
        <p class="mb-1" style="color:#d11d5d; font-weight:600;">Events at Vignan TBI</p>
        <h2 style="font-weight:700;">Driving Innovation Through <span class="kohli">Collaboration</span></h2>
      </div>
      <!-- Right Column -->
      <div class="col-md-6">
        <p align="justify">
          At Vignan Technology Business Incubator (TBI), we believe that innovation thrives when great minds connect.
          Our events are designed to empower aspiring entrepreneurs, early-stage startups, students, and industry
          leaders
          by fostering collaboration, mentorship, and exposure to real-world challenges.
        </p>
      </div>
    </div>


    <!-- First Row of Cards -->
    <div class="row g-4 mb-4">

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
      <!-- <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img19.jpg" alt="StartUp Spark" class="spark-card-img">
          <h5 class="spark-card-title">StartUp Spark</h5>
          <p class="spark-card-text" align="justify">A quarterly showcase where budding entrepreneurs pitch their
            startup ideas to mentors and potential investors.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img20.jpg" alt="IdeaIgnite" class="spark-card-img">
          <h5 class="spark-card-title">IdeaIgnite</h5>
          <p class="spark-card-text" align="justify">A curated idea validation session where early-stage founders
            present raw startup concepts. Industry mentors provide real-time feedback.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img21.jpg" alt="Pitch Perfect" class="spark-card-img">
          <h5 class="spark-card-title">Pitch Perfect</h5>
          <p class="spark-card-text" align="justify">A monthly pitch practice event where startups present their
            investor pitch decks to a panel of seasoned entrepreneurs.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
    </div> -->

      <!-- Second Row of Cards -->
      <!-- <div class="row g-4">
      <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img22.jpg" alt="Innovation Hackathon" class="spark-card-img">
          <h5 class="spark-card-title">Founder’s Circle</h5>
          <p class="spark-card-text" align="justify">A closed-door roundtable event where startup founders share their
            journeys, struggles, and breakthroughs.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img23.jpg" alt="Founder’s Roundtable" class="spark-card-img">
          <h5 class="spark-card-title">Demo Day</h5>
          <p class="spark-card-text" align="justify">A high-stakes event where incubated startups demo their validated
            products to angel investors, VCs, and ecosystem partners.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="spark-card">
          <img src="logos/img24.jpg" alt="ScaleUp Bootcamp" class="spark-card-img">
          <h5 class="spark-card-title">Policy to Product</h5>
          <p class="spark-card-text" align="justify"> A monthly pitch practice event where startups present their
            investor pitch decks to a panel of seasoned entrepreneurs.</p>
          <a href="#" class="spark-btn">Register Now</a>
        </div>
      </div>
    </div> -->
    </div>
  </div>
  </section>

  <!--launchpads events-->
  <!--launchpads events-->
  <section class="">
  <div class="container lanch py-5">
    <div class="row">

      <!-- Left Side -->
      <div class="col-md-6">
        <!-- First Row -->
        <div class="row mb-3">
          <!-- Card -->
          <div class="col-md-6 d-flex">
            <div class="lanch-card card2 w-100">
              <div class="bottom-text">Vignan TBI: Innovation in Every Interaction</div>
            </div>
          </div>
          <!-- Image -->
          <!-- First Row Image -->
          <div class="col-md-6 d-flex">
            <img src="logos/img25.jpg" alt="Event Image" class="img-fluid lanch-img">
          </div>
        </div>

        <!-- Second Row -->
        <div class="row">
          <div class="col-12">
            <img src="logos/img26.jpg" alt="Event Image" class="img-fluid lanch-img">
          </div>
        </div>
      </div>

      <!-- Right Side -->
      <div class="col-md-6">
        <p class="lanch-kicker mb-1">Fueling ideas through impactful events</p>
        <h2 class="mb-3">We don’t just host events — we build <span class="kohli">launchpads</span> for innovation.
        </h2>
        <p align="justify">
          At Vignan TBI, every event is crafted to spark collaboration, ignite entrepreneurship,
          and accelerate growth.
        </p>
        <p align="justify">
          From startup summits to innovation showcases, our events are tailored to connect visionaries,
          investors, mentors, and changemakers — all in one powerful ecosystem.
        </p>

        <!-- Features -->
        <div class="lanch-feature mb-4">
          <img src="logos/img27.png" alt="Startup Showcases">
          <h6>Startup Showcases</h6>
          <p class="mb-0" align="justify">Shine a spotlight on emerging ventures with high-impact demo days, pitch
            sessions, and networking that open real opportunities.</p>
        </div>

        <div class="lanch-feature">
          <img src="logos/img28.png" alt="Innovation Days">
          <h6>Innovation Days</h6>
          <p class="mb-0" align="justify">Celebrate creativity with themed events that bring together students,
            researchers, and entrepreneurs for ideation, prototyping, and collaboration.</p>
        </div>

      </div>

    </div>
  </div>
  </section>

  <!-- Past Events Section -->
  <!-- <section class="past-events-section bg-light py-5" id="past-events">
    <div class="container"> -->

      <!-- Heading -->
      <!-- <div class="row mb-5 align-items-center">
        <div class="col-md-6">
          <p class="mb-0" style="color:#d11d5d; font-weight:600;">Past Events</p>
          <h2 class="section-title">
            Explore Our <span class="kohli">Event Archives</span>
          </h2>
        </div>

        <div class="col-md-6">
          <p align="justify">
            Over the years, Vignan TBI has conducted startup showcases,
            investor meets, hackathons, innovation challenges, workshops,
            and entrepreneurial bootcamps. Explore our event journey.
          </p>
        </div>
      </div> -->

      <!-- Archive List -->
      <!-- Slider Wrapper -->
      <!-- <div class="past-events-wrapper position-relative"> -->

        <!-- Left Arrow -->
        <!-- <div class="custom-prev">
          <i class="fas fa-chevron-left"></i>
        </div> -->

        <!-- Swiper -->
        <!-- <div class="swiper pastEventsSwiper">
          <div class="swiper-wrapper"> -->


           <!-- Card 1 -->
            <!-- <div class="swiper-slide">
              <div class="archive-card text-center">
                <div class="archive-icon">
                  <i class="fas fa-calendar-alt"></i>
                </div>

                <h4>2026–27</h4>

                <p>
                  Pitch sessions, founder meetups, entrepreneurship camps.
                </p>

                <a href="#events2026" class="archive-btn">
                  View Events <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div> -->
            <!-- Card 2 -->
            <!-- <div class="swiper-slide">
              <div class="archive-card text-center">
                <div class="archive-icon">
                  <i class="fas fa-calendar-alt"></i>
                </div>

                <h4>2025–26</h4>

                <p>
                  Pitch sessions, founder meetups, entrepreneurship camps.
                </p>

                <a href="#events2025" class="archive-btn">
                  View Events <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div> -->

            <!-- Card 3 -->
            <!-- <div class="swiper-slide">
              <div class="archive-card text-center">
                <div class="archive-icon">
                  <i class="fas fa-calendar-alt"></i>
                </div>

                <h4>2024–25</h4>

                <p>
                  Hackathons, founder meets,
                  technology showcases.
                </p>

                <a href="#events2024" class="archive-btn">
                  View Events <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div> -->

            <!-- Card 4 -->
            <!-- <div class="swiper-slide">
              <div class="archive-card text-center">
                <div class="archive-icon">
                  <i class="fas fa-calendar-alt"></i>
                </div>

                <h4>2023–24</h4>

                <p>
                  Entrepreneurship programs,
                  innovation awareness events.
                </p>

                <a href="#events2023" class="archive-btn">
                  View Events <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>

          </div>
        </div> -->

        <!-- Right Arrow -->
        <!-- <div class="custom-next">
          <i class="fas fa-chevron-right"></i>
        </div>

      </div>
    </div>
  </section> -->


<section id="events" class="year-events-section py-5">
    <div class="container">

        <h2 class="mb-4 section-title">
            Our <span class="kohli">Events</span>
        </h2>

        <div class="row">

            <!-- 2026-27 Events -->
            <!-- <?php foreach ($upcomingEvents2026 as $event): ?>
            <div class="col-lg-4 col-md-6 mb-4 live-event"
                 data-event-date="<?= htmlspecialchars($event['date_iso']) ?>">

                <div class="spark-card">
                    <img src="<?= htmlspecialchars($event['image']) ?>"
                         alt="<?= htmlspecialchars($event['alt']) ?>"
                         class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">
                            <?= htmlspecialchars($event['title']) ?>
                        </h5>

                        <p class="spark-card-text" align="justify">
                            <?= htmlspecialchars($event['long_description']) ?>
                        </p> -->

                        <!-- <a href="<?= htmlspecialchars($event['whatsapp_url']) ?>"
                           class="event-register-text"
                           target="_blank"
                           rel="noopener">
                            Register Now
                        </a> -->
                    <!-- </div>
                </div>
            </div>
            <?php endforeach; ?> -->


            <!-- 2025-26 Events -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img71.jpg" alt="Pitch Day" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Vignan TBI Wins Bharat Incubator Award 2025</h5>
                        

<p class="spark-card-text event-description">
    Vignan Technology Business Incubator (Vignan TBI) achieved a
    significant milestone by winning the Bharat Incubator Award
    2025 in recognition of its outstanding contribution to
    promoting innovation, entrepreneurship, and startup development.
    This achievement highlights its commitment to nurturing aspiring
    entrepreneurs, supporting innovative ideas, and strengthening
    the startup ecosystem.
</p>

<a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>


                        <!-- <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20register%20for%20Pitch%20Day"
                           class="event-register-text" target="_blank" rel="noopener">
                            Register Now
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img72.jpg" alt="Hackathon" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Cisco Neovation Program</h5>
                        <p class="spark-card-text event-description" align="justify">
                            Vignan Technology Business Incubator (Vignan TBI) conducted the Cisco Neovation Program in association with Cisco to promote innovation and technology- driven problem solving among students.
                        </p>

                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                        <!-- <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20register%20for%20Hackathon"
                           class="event-register-text" target="_blank" rel="noopener">
                            Register Now
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img73.jpg" alt="Inauguration of CSL Lab & DST Faculty Development Program" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Inauguration of CSL Lab & DST Faculty Development Program</h5>
                        <p class="spark-card-text event-description" align="justify">
                            The CSL I D&D Lab was inaugurated at Vignan University under the initiative of Vignan Technology Business Incubator (Vignan TBI).
                        </p>

                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                        <!-- <a href="https://wa.me/918500897550?text=Hi%20I%20want%20to%20register%20for%20IdeaIgnite"
                           class="event-register-text" target="_blank" rel="noopener">
                            Register Now
                        </a> -->
                    </div>
                </div>
            </div>


            <!-- 2024-25 Events -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img74.jpg" alt="V'3nan Entrepreneurship Development Program (edp)" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">V'3nan Entrepreneurship Development Program (edp)</h5>
                        <p class="spark-card-text event-description">
                            S DST TBI A Fur Day Vignan Technology Business Incubator (Vignan TBI) organized an Entrepreneurship Development Program (EDP) for students and aspiring entrepreneurs to promote entrepreneurial awareness and encourage them to explore business opportunities.
                        </p>

                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img75.jpg" alt="FDP" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Cisco DeepTech & IoT Faculty Development Outreach</h5>
                        <p class="spark-card-text event-description">
                            AICTE-sponsored 5-Day Faculty Development Program (FDP) was conducted to enhance the knowledge and skills of faculty members in areas related to innovation, entrepreneurship, and emerging technologies.
                        </p>

                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img76.jpg" alt="PM ICAi MSME & STARTUP YATRA" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">PM ICAi MSME & STARTUP YATRA</h5>
                        <p class="spark-card-text event-description">
                            Abdul R Owaisi from Vignan Technology Business Incubator (Vignan TBI) served as a judge at the Startup Tank Session during the ICAI Startup Sphere 2024 held at the Institute of Chartered Accountants of India (ICAI), where he evaluated innovative startup ideas and provided valuable insights and guidance to aspiring entrepreneurs.
                        </p>

                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>


            <!-- 2023-24 Events -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img77.jpg" alt="Stanford Consultant Djoko" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Visit and Mentoring Session by Stanford Consultant Djoko</h5>
                        <p class="spark-card-text event-description">
                            Mr.Djoko, a consultant associated with Stanford University, visited Vignan Technology Business Incubator (Vignan TBI) and conducted a mentoring session for student entrepreneurs and startup teams.
                        </p>
                         <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img78.jpg" alt="ROUND TABLE MEET" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">Andhra Pradesh</h5>
                        <p class="spark-card-text event-description">
                            Representatives from Vignan Technology Business Incubator (Vignan TBI) participated in the Round Table Incubators Meet Andhra Pradesh, organized to bring together incubators across the state for collaborative discussions, knowledge sharing, networking, and strengthening the startup ecosystem.
                        </p>
                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="spark-card">
                    <img src="logos/img79.jpg" alt="WISE Tech India Pitchathon 2025" class="spark-card-img">

                    <div class="spark-card-body">
                        <h5 class="spark-card-title">WISE Tech India Pitchathon 2025: Andhra & Telangana Edition</h5>
                        <p class="spark-card-text event-description">
                            WISE Tech India Pitchathon 2025 - Andhra & Telangana Edition was conducted with participation from startups associated with Vignan Technology Business Incubator (Vignan TBI).
                        </p>
                        <a href="javascript:void(0)"
   class="read-more-link"
   onclick="toggleReadMore(this)">
    Read More
</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- Events Gallery -->
<div class="container py-5 gallery">

    <!-- Heading -->
    <h2 class="text-center mb-4">
        Gallery of <span class="kohli">Innovation</span>
    </h2>

    <div class="row g-4" id="galleryContainer">

        <!-- Existing 12 Images -->

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img84.jpg" alt="Gallery Image 1" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img21.jpg" alt="Gallery Image 2" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img29.png" alt="Gallery Image 3" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img34.jpg" alt="Gallery Image 4" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img38.jpg" alt="Gallery Image 5" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img41.jpg" alt="Gallery Image 6" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img44.jpg" alt="Gallery Image 7" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img43.jpg" alt="Gallery Image 8" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img48.jpg" alt="Gallery Image 9" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img47.jpg" alt="Gallery Image 10" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img73.jpg" alt="Gallery Image 11" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img77.jpg" alt="Gallery Image 12" class="img-fluid gallery-img">
            </div>
        </div>


        <!-- Additional 16 Images -->

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img26.jpg" alt="Gallery Image 13" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img85.jpg" alt="Gallery Image 14" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img86.jpg" alt="Gallery Image 15" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img87.jpg" alt="Gallery Image 16" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img88.jpg" alt="Gallery Image 17" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img89.jpg" alt="Gallery Image 18" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img90.jpg" alt="Gallery Image 19" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img91.jpg" alt="Gallery Image 20" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img92.jpg" alt="Gallery Image 21" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img93.jpg" alt="Gallery Image 22" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img94.jpg" alt="Gallery Image 23" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img95.jpg" alt="Gallery Image 24" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img96.jpg" alt="Gallery Image 25" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img97.jpg" alt="Gallery Image 26" class="img-fluid gallery-img">
            </div>
        </div>

        <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img98.jpg" alt="Gallery Image 27" class="img-fluid gallery-img">
            </div>
        </div>

        <!-- <div class="col-md-4 gallery-item">
            <div class="gallery-card">
                <img src="logos/img93.png" alt="Gallery Image 28" class="img-fluid gallery-img">
            </div>
        </div> -->

    </div>

    <!-- Load More Button -->
    <div class="text-center mt-4">
        <button type="button" id="loadMoreBtn" class="btn gallery-load-more">
            Load More
        </button>
    </div>

</div>



  <br class="hide-on-mobile">
  <!--footer-->
  <!--footer-->
  <?php include 'footer.php'; ?>



  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      document.querySelectorAll("[data-event-date]").forEach(eventCard => {
        const eventDate = new Date(eventCard.dataset.eventDate);
        eventDate.setHours(0, 0, 0, 0);

        if (eventDate < today) {
          eventCard.querySelectorAll(".event-register-text, .spark-btn").forEach(button => {
            button.style.display = "none";
          });
        }
      });
    });
  </script>

  <script>
    new Swiper(".pastEventsSwiper", {
      loop: true,
      spaceBetween: 25,

      navigation: {
        nextEl: ".custom-next",
        prevEl: ".custom-prev",
      },

      breakpoints: {
        0: {
          slidesPerView: 1
        },
        768: {
          slidesPerView: 2
        },
        992: {
          slidesPerView: 3
        }
      }
    });
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const buttons = document.querySelectorAll(".gallery-btn");
      const years = document.querySelectorAll(".gallery-year");

      buttons.forEach(btn => {
        btn.addEventListener("click", () => {
          // remove active from all
          buttons.forEach(b => b.classList.remove("active"));
          btn.classList.add("active");

          const filter = btn.getAttribute("data-filter");

          years.forEach(item => {
            if (filter === "all" || item.getAttribute("data-year") === filter) {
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
document.addEventListener("DOMContentLoaded", function () {

    const descriptions = document.querySelectorAll(
        ".year-events-section .event-description"
    );

    descriptions.forEach(function (description) {

        const button = description.nextElementSibling;

        if (!button || !button.classList.contains("read-more-link")) {
            return;
        }

        // Check whether the description exceeds four lines
        if (description.scrollHeight <= description.clientHeight + 1) {
            button.classList.add("hidden");
        } else {
            button.classList.remove("hidden");
        }

    });

});

function toggleReadMore(button) {

    const description = button.previousElementSibling;

    description.classList.toggle("expanded");

    if (description.classList.contains("expanded")) {
        button.textContent = "Read Less";
    } else {
        button.textContent = "Read More";
    }
}
</script>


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


document.addEventListener("DOMContentLoaded", function () {

    const galleryItems = document.querySelectorAll("#galleryContainer .gallery-item");
    const loadMoreBtn = document.getElementById("loadMoreBtn");

    const itemsPerClick = 9;
    let visibleItems = 0;

    function showGalleryItems() {

        const nextVisibleItems = Math.min(
            visibleItems + itemsPerClick,
            galleryItems.length
        );

        for (let i = visibleItems; i < nextVisibleItems; i++) {
            galleryItems[i].style.display = "block";
        }

        visibleItems = nextVisibleItems;

        // Hide button when all images are displayed
        if (visibleItems >= galleryItems.length) {
            loadMoreBtn.style.display = "none";
        }
    }

    // Show first 9 images on page load
    showGalleryItems();

    // Show next 9 images on button click
    loadMoreBtn.addEventListener("click", showGalleryItems);

});


  </script>




</body>

</html>
