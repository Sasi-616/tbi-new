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
                    <li class="nav-item active">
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

    <!--startup page about-->
    <!--startup page about-->
    <section class="startup">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-md-6">
                    <h2 class="startup-title">A Launchpad Built for Bold <span class="kohli">Disruptors</span></h2>
                    <p class="startup-desc" align="justify">
                        Vignan TBI provides an empowering environment for startups, researchers, and entrepreneurs.
                        Discover the benefits of working in a space built to nurture innovation, collaboration.
                    </p>

                    <!-- Feature 1 -->
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>End-to-End Startup Support</h5>
                            <p>From ideation to commercialization, we guide startups at every step of their journey.</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="startup-feature">
                        <div class="icon-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5>State-of-the-Art Infrastructure</h5>
                            <p>Plug into high-end labs, co-working spaces, and rapid prototyping facilities designed for
                                innovation.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 text-center">
                    <img src="images/img88.png" alt="Startup Support" class="startup-image img-fluid">
                </div>
            </div>
        </div>
    </section>


    <!--why incubate cards-->
    <!--why incubate cards-->
    <section class="incubate-section py-5">
        <div class="container">
            <!-- Heading -->
            <h2 class="text-center mb-5">Why Incubate at <span class="kohli">Vignan TBI</span></h2>

            <!-- Row 1: Three Cards -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <img src="images/img58.png" alt="Expert Mentorship" class="incubate-icon mb-3">
                        <h5>Expert Mentorship</h5>
                        <p>Guidance from industry veterans and successful entrepreneurs to help you navigate challenges.
                        </p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <img src="images/img59.png" alt="Access to Grants & Funding" class="incubate-icon mb-3">
                        <h5>Access to Grants & Funding</h5>
                        <p>Connect with investors and access government grants to fuel your growth.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <img src="images/img60.png" alt="R&D Support & Labs" class="incubate-icon mb-3">
                        <h5>R&D Support & Labs</h5>
                        <p>State-of-the-art laboratories and research facilities to develop your product.</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: Two Cards Centered -->
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <img src="images/img61.png" alt="Networking Opportunities" class="incubate-icon mb-3">
                        <h5>Networking Opportunities</h5>
                        <p>Engage with a vibrant ecosystem of startups, investors, and mentors.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="incubate-card text-center h-100 d-flex flex-column">
                        <img src="images/img62.png" alt="Business Development" class="incubate-icon mb-3">
                        <h5>Business Development</h5>
                        <p>Receive support in marketing, sales, and strategic partnerships to scale your business.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--startup page bg-cards-->
    <!--startup page bg-cards-->
    <section class="idea-section py-5  bg-light">
        <div class="container">
            <!-- Heading -->
            <h2 class="text-center mb-5">Have an Idea? Let's Build It <br><span class="kohli"> Together</span></h2>

            <!-- Row: 4 Gradient Cards -->
            <div class="row">
                <!-- Card 1 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card1 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Student Innovators</h5>
                        <p align="justify">We empower students who are brimming with creativity and curiosity to
                            transform their concepts into real-world solutions.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card2 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Research Teams</h5>
                        <p align="justify">Researchers hold the key to breakthrough technologies — and we help unlock
                            their potential. Vignan TBI works closely with academic researchers.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card3 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Early-stage Startups</h5>
                        <p align="justify">The early stages of a startup are the most critical. We offer early-stage
                            founders a robust support system including infrastructure, funding opportunities.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-3 mb-4">
                    <div class="idea-card card4 text-white  h-100 d-flex flex-column">
                        <h5 class="mb-3">Tech-Based Solutions</h5>
                        <p align="justify">If your startup leverages technology to create meaningful change, Vignan TBI
                            is the place to be. From AI and IoT to biotech and green energy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--startups from vignan-->
    
<section class="start-ups py-5">
    <div class="container">

        <!-- Heading and Description -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h2 class="project font-weight-bold">
                    Startups That Took Off from
                    <span class="kohli">Vignan TBI</span>
                </h2>
            </div>

            <div class="col-md-6">
                <p align="justify">
                    Startups nurtured at Vignan TBI have gone on to make remarkable strides across diverse sectors.
                    From securing funding to launching impactful products, our alumni are transforming industries
                    and communities a like.
                </p>
            </div>
        </div>

        <!-- Startup Cards -->
        <div class="row startup-grid">

            <!-- 1. AgroTechX -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/img73.jpg" alt="AgroTechX" class="expert-icon">
                        <h5 class="expert-title">AgroTechX</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Smart farming solutions for small-scale farmers to increase yield and reduce waste.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 2. MediCare AI -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/img64.png" alt="MediCare AI" class="expert-icon">
                        <h5 class="expert-title">MediCare AI</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Smart farming solutions for small-scale farmers to increase yield and reduce waste.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 3. EduPlay -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/img74.jpg" alt="EduPlay" class="expert-icon">
                        <h5 class="expert-title">EduPlay</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Gamified learning platform making education engaging for children.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 4. HerbChick -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/herbchick.jpeg" alt="HerbChick" class="expert-icon">
                        <h5 class="expert-title">HerbChick</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            HerbChick is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 5. Vayuveda -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/vayuveda.png" alt="Vayuveda" class="expert-icon">
                        <h5 class="expert-title">Vayuveda</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Vayuveda  is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 6. Anvesh Smart Waste Management -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/anvesh.jpeg" alt="Anvesh Smart Waste Management" class="expert-icon">
                        <h5 class="expert-title">Anvesh Smart Waste Management</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Anvesh Smart Waste Management is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 7. Resilient Shield Private Limited -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/resilient-shield.jpeg" alt="Resilient Shield Private Limited" class="expert-icon">
                        <h5 class="expert-title">Resilient Shield Private Limited</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Resilient Shield Private Limited is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 8. Lami Co fit -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/lami-co-fit.png" alt="Lami Co fit" class="expert-icon">
                        <h5 class="expert-title">Lami Co fit</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Lami Co fit is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 9. SRI GP Avens Private Limited -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/sri-gp-avens.jpeg" alt="SRI GP Avens Private Limited" class="expert-icon">
                        <h5 class="expert-title">SRI GP Avens Private Limited</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            SRI GP Avens Private Limited is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 10. Ekdros Private Limited -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/ekdros.jpeg" alt="Ekdros Private Limited" class="expert-icon">
                        <h5 class="expert-title">Ekdros Private Limited</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Ekdros Private Limited is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 11. Delta Things Private Limited -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/delta-things.jpeg" alt="Delta Things Private Limited" class="expert-icon">
                        <h5 class="expert-title">Delta Things Private Limited</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Delta Things Private Limited is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 12. Maawaabro IT Solutions Pvt ltd -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/maawaabro.png" alt="Maawaabro IT Solutions Pvt ltd" class="expert-icon">
                        <h5 class="expert-title">Maawaabro IT Solutions Pvt ltd</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Maawaabro IT Solutions Pvt ltd is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 13. Grafito -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/grafito.png" alt="Grafito" class="expert-icon">
                        <h5 class="expert-title">Grafito</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Grafito is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 14. Hictech -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/hictech.jpeg" alt="Hictech" class="expert-icon">
                        <h5 class="expert-title">Hictech</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Hictech is an innovative startup working in the field of Technology / AI. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 15. Hindustan Recycling Hub -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/hindustan-recycling-hub.jpeg" alt="Hindustan Recycling Hub" class="expert-icon">
                        <h5 class="expert-title">Hindustan Recycling Hub</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Hindustan Recycling Hub is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 16. Vidya Technos -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/vidya-technos.jpeg" alt="Vidya Technos" class="expert-icon">
                        <h5 class="expert-title">Vidya Technos</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Vidya Technos is an innovative startup working in the field of Technology / AI. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 17. DessinRx -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/dessinrx.jpeg" alt="DessinRx" class="expert-icon">
                        <h5 class="expert-title">DessinRx</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            DessinRx is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 18. Nutri Revive -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/nutri-revive.jpeg" alt="Nutri Revive" class="expert-icon">
                        <h5 class="expert-title">Nutri Revive</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Nutri Revive is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 19. Foo Foods -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/foo-foods.jpeg" alt="Foo Foods" class="expert-icon">
                        <h5 class="expert-title">Foo Foods</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Foo Foods is an innovative startup working in the field of Agriculture / Food Processing. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 20. Caranrose -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/caranrose.jpeg" alt="Caranrose" class="expert-icon">
                        <h5 class="expert-title">Caranrose</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Caranrose is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 21. Amritattava -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/amritattava.png" alt="Amritattava" class="expert-icon">
                        <h5 class="expert-title">Amritattava</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Amritattava is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 22. Bagmo -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/bagmo.jpg" alt="Bagmo" class="expert-icon">
                        <h5 class="expert-title">Bagmo</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Bagmo is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 23. EXSURE -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/exsure.jpeg" alt="EXSURE" class="expert-icon">
                        <h5 class="expert-title">EXSURE</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            ExoDS is a targeted exosome-based drug delivery vehicle
                            designed to deliver chemotherapy directly to cancer cells,
                            including cancer stem cells. This platform reduces
                            chemotoxicity by over 30%, lowers drug development costs by
                            repurposing existing drugs, and decreases tumor relapse
                            rates. It is being developed as a safe and efficient precision
                            therapy alternative.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 24. Tech Atriocare -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/tech- atriocare.jpeg" alt="Tech Atriocare" class="expert-icon">
                        <h5 class="expert-title">Tech Atriocare</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Tech Atriocare is an innovative startup working in the field of Technology / AI. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 25. Cavaxion -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/cavaxion.png" alt="Cavaxion" class="expert-icon">
                        <h5 class="expert-title">Cavaxion</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Cavaxion is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 26. SamparkBindhu -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-blue">
                        <img src="images/startups/samparkbindhu.jpeg" alt="SamparkBindhu" class="expert-icon">
                        <h5 class="expert-title">SamparkBindhu</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            SamparkBindhu is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 27. Jesvid Cryo -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-orange">
                        <img src="images/startups/jesvid-cryo.jpeg" alt="Jesvid Cryo" class="expert-icon">
                        <h5 class="expert-title">Jesvid Cryo</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            Jesvid Cryo is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

            <!-- 28. 30 M Genomics -->
            <div class="col-lg-4 col-md-6 mb-4 startup-item">
                <div class="expert">
                    <div class="expert-top bg-green">
                        <img src="images/startups/30m-genomics.png" alt="30 M Genomics" class="expert-icon">
                        <h5 class="expert-title">30 M Genomics</h5>
                    </div>
                    <div class="expert-body">
                        <p class="startup-description">
                            30 M Genomics is an innovative startup working in the field of Innovation & Technology. The startup focuses on developing impactful solutions, improving customer experience, and creating sustainable business opportunities through technology and innovation.
                        </p>
                        <a href="javascript:void(0)" class="startup-read-more">Read More</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- View More / View Less -->
        

        <div class="startup-buttons">
    <button type="button" id="startupViewMore" class="startup-view-btn">
                View More
            </button>

    <a href="images/startups.pdf" target="_blank" class="view-pdf-btn">
        <i class="bi bi-file-earmark-pdf-fill"></i>
        View PDF
    </a>
</div>

    </div>
</section>


    <br class="hide-on-mobile">
    <!-- Startups That Raised Funding -->
    
<section class="funded-startups py-5 bg-light">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <h2 class="section-title">Startups That Raised Funding with <span class="kohli">Vignan TBI</span></h2>
            <p class="mt-3">
                Through mentorship, investor networking, and pitch support, these startups successfully secured
                funding and accelerated their growth journey.
            </p>
        </div>

        <!-- Cards -->
        <div class="row">

            <!-- Startup 1 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img82.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>DessinRx Health Care Pvt Ltd</h5>
                    <p class="funding-description">
                        Developing M-ARC (Microwave Ablation & Resection System), an AI-assisted surgical innovation for breast cancer mastectomy. M-ARC features malleable, self-retaining arms for uniform traction, reducing complications like necrosis and seroma while lowering surgical assistant dependency.
                    </p>
                    <button class="read-more-btn" type="button">Read More</button>
                    <h6>Stage: Clinical Prototype</h6>
                </div>
            </div>

            <!-- Startup 2 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img81.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>Amritattava Nutrition Pvt Ltd</h5>
                    <p class="funding-description">
                        Formulating clinical-grade nutrition and therapeutic food supplements using native bio-active botanical ingredients to combat metabolic disorders and micro-nutrient deficiencies.
                    </p>
                    <button class="read-more-btn" type="button">Read More</button>
                    <h6>Stage: Market Rollout</h6>
                </div>
            </div>

            <!-- Startup 3 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img14.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>EXSURE Private Limited</h5>
                    <p class="funding-description">
                        Engineering proprietary nanocarrier platforms for targeted therapeutic delivery, optimizing bioavailability while minimizing off-target toxicity in chronic oncology treatments.
                    </p>
                    <button class="read-more-btn" type="button">Read More</button>
                    <h6>Stage: Pre-Clinical Testing</h6>
                </div>
            </div>

            <!-- Startup 4 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img83.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>Tech Atriocare Pvt Ltd</h5>
                    <p class="funding-description">
                        Specializing in non-invasive intranasal formulations that bypass the blood-brain barrier for rapid therapeutic absorption. The venture has also trained 24 university research interns.
                    </p>
                    <!-- <button class="read-more-btn" type="button">Read More</button> -->
                    <h6>Stage: Formulation Pilot</h6>
                </div>
            </div>

            <!-- Startup 5 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img84.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>SamparkBindhu Solutions Pvt Ltd</h5>
                    <p class="funding-description">
                        B2B agricultural marketplace integrating Farmer Producer Organizations (FPOs) directly with food processing enterprises, eliminating middlemen and streamlining agricultural procurement.
                    </p>
                    <button class="read-more-btn" type="button">Read More</button>
                    <h6>Stage: Active Scaling</h6>
                </div>
            </div>

            <!-- Startup 6 -->
            <div class="col-md-4 mb-4">
                <div class="funding-card h-100">
                    <img src="images/img85.jpg" alt="" class="img-fluid mb-3 rounded">
                    <h5>Teampower Infrastructure Pvt Ltd</h5>
                    <p class="funding-description">
                        Designing purpose-built electric tricycles and accessible mobility platforms for persons with disabilities and last-mile urban logistics, using lightweight high-durability composites.
                    </p>
                    <button class="read-more-btn" type="button">Read More</button>
                    <h6>Stage: Road-Tested Prototype</h6>
                </div>
            </div>

        </div>
    </div>
</section>

    <style>
        .funded-startups {
            background: #fff;
        }

        .funding-card {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: 0.3s;
        }

        .funding-card:hover {
            transform: translateY(-5px);
        }

        .funding-card img {
            width: 100%;
            border-radius: 16px;
        }

        .funding-card h5 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .funding-card h6 {
            color: #C2185B;
            font-weight: 700;
            margin-top: 15px;
        }
    </style>
    <!--startup page end-->
    <!--startup page end-->
    <div class="container growing">
        <div class="row align-items-center">

            <!-- Left Side Image -->
            <div class="col-md-6">
                <img src="images/img68.jpg" alt="Growing Startups" class="img-fluid growing-image">
            </div>

            <!-- Right Side Content -->
            <div class="col-md-6">
                <h2 class="growing-heading">All-in-One Support for <span class="kohli">Growing Startups</span></h2>
                <p class="growing-text" align="justify">
                    At Vignan TBI, we provide comprehensive support to help startups grow faster and smarter.
                    From one-on-one business mentorship by experienced entrepreneurs to expert assistance in
                    IP protection and legal formalities, we ensure you’re backed at every step.
                </p>

                <!-- First Feature -->
                <div class="growing-feature">
                    <img src="images/img66.png" alt="Business Mentorship" class="growing-icon">
                    <h5>Business Mentorship</h5>
                    <p>One-on-one guidance from experienced entrepreneurs and industry experts.</p>
                </div>

                <!-- Second Feature -->
                <div class="growing-feature">
                    <img src="images/img67.png" alt="Product Prototyping" class="growing-icon">
                    <h5>Product Prototyping</h5>
                    <p>Access to labs and workshops to build and test your prototypes.</p>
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
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".funding-card").forEach(function (card) {

        const description = card.querySelector(".funding-description");
        const button = card.querySelector(".read-more-btn");

        if (!description || !button) return;

        button.addEventListener("click", function () {

            description.classList.toggle("expanded");

            if (description.classList.contains("expanded")) {
                button.textContent = "Read Less";
            } else {
                button.textContent = "Read More";
            }

        });

    });

});
</script>

 
<script>
document.addEventListener("DOMContentLoaded", function () {

    const startupItems = document.querySelectorAll(".startup-item");
    const viewMoreButton = document.getElementById("startupViewMore");

    const cardsPerClick = 6;
    let visibleCount = 6;

    // Show cards in batches of 6
    function updateStartupCards() {

        startupItems.forEach(function (card, index) {

            card.style.display = index < visibleCount ? "flex" : "none";

        });

        // Hide button when all cards are visible
        if (visibleCount >= startupItems.length) {
            viewMoreButton.style.display = "none";
        } else {
            viewMoreButton.style.display = "inline-block";
            viewMoreButton.textContent = "View More";
        }

        checkStartupDescriptions();
    }

    // Read More / Read Less visibility
    function checkStartupDescriptions() {

        document.querySelectorAll(".startup-description").forEach(function (description) {

            const button = description.nextElementSibling;

            if (!button || !button.classList.contains("startup-read-more")) {
                return;
            }

            if (description.scrollHeight <= description.clientHeight + 1) {
                button.classList.add("hidden");
            } else {
                button.classList.remove("hidden");
            }

        });
    }

    // Load next 6 cards on every click
    viewMoreButton.addEventListener("click", function () {

        visibleCount = Math.min(
            visibleCount + cardsPerClick,
            startupItems.length
        );

        updateStartupCards();

    });

    // Individual Read More / Read Less
    document.querySelectorAll(".startup-read-more").forEach(function (button) {

        button.addEventListener("click", function () {

            const description = this.previousElementSibling;

            description.classList.toggle("expanded");

            this.textContent = description.classList.contains("expanded")
                ? "Read Less"
                : "Read More";

        });

    });

    // Initial display
    updateStartupCards();

});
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




</body>

</html>