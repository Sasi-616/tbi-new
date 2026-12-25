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

<STYLE>
    

</STYLE>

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
    <!-- ── MAIN CONTENT ── -->
    <section class="">
        <div class="container py-5">
            <h2 class="startup-title" style="font-weight:700;">Frequently Asked <span class="kohli">Questions</span></h2>

            <!-- ════════════ SECTION 1: About Vignan TBI ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-building"></i> About Vignan TBI
            </div>

            <div class="faq-item active" id="faq-1">
                <div class="faq-question" onclick="toggleFAQ('faq-1')">
                    <span class="faq-question-text">1. What is Vignan TBI?</span>
                    <i class="bi bi-chevron-up faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI (Technology Business Incubator) is the official startup
                            incubation centre of Vignan's Foundation for Science, Technology
                            &amp; Research (VFSTR), Guntur, Andhra Pradesh. It is recognized
                            by DPIIT under the Startup India initiative.
                        </p>
                        <p>
                            It functions as a recognized academic and entrepreneurship body
                            committed to nurturing innovation, supporting early-stage
                            startups, and building a sustainable technology-driven ecosystem
                            in the region.
                        </p>
                        <p>
                            With a mission to bridge the gap between academia and industry,
                            Vignan TBI empowers students, alumni, faculty, and external
                            entrepreneurs to transform innovative ideas into viable,
                            market-ready businesses through mentorship, funding access,
                            R&amp;D support, and networking.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-2">
                <div class="faq-question" onclick="toggleFAQ('faq-2')">
                    <span class="faq-question-text">2. Is Vignan TBI a government-recognized incubator?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Yes. Vignan TBI is recognized by DPIIT under the Startup India
                            initiative and is also supported by NSTEDB (National Science &amp;
                            Technology Entrepreneurship Development Board) under DST,
                            Government of India.
                        </p>
                        <p>
                            This recognition makes it a credible platform for startups seeking
                            government-backed support, grants, and policy benefits under
                            national startup schemes.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-3">
                <div class="faq-question" onclick="toggleFAQ('faq-3')">
                    <span class="faq-question-text">3. Where is Vignan TBI located?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI is located on the Vignan's FSTR University campus at
                            Vadlamudi, Guntur District, Andhra Pradesh – 522213. The campus is
                            well-connected by road and rail and offers full infrastructure
                            including labs, co-working spaces, and hostel facilities.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-4">
                <div class="faq-question" onclick="toggleFAQ('faq-4')">
                    <span class="faq-question-text">4. What sectors does Vignan TBI focus on?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI supports technology-driven startups across the
                            following priority sectors:
                        </p>
                        <p>
                            <strong>AgriTech · MedTech / HealthTech · EdTech · Manufacturing &amp;
                                Industry 4.0 · CleanTech / GreenTech · Artificial Intelligence
                                &amp; Deep Tech · Social Innovation</strong>
                        </p>
                        <p>
                            Startups outside these sectors with a strong technology component
                            are also evaluated on a case-by-case basis.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 2: Eligibility ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-person-check"></i> Eligibility
            </div>

            <div class="faq-item" id="faq-5">
                <div class="faq-question" onclick="toggleFAQ('faq-5')">
                    <span class="faq-question-text">5. Who is eligible to apply for incubation at Vignan TBI?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Students, alumni, faculty members of Vignan University, and
                            external entrepreneurs with innovative, technology-driven ideas
                            are eligible to apply. The startup should preferably be at the
                            ideation, pre-seed, or early stage of development.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-6">
                <div class="faq-question" onclick="toggleFAQ('faq-6')">
                    <span class="faq-question-text">6. Can external entrepreneurs (non-Vignan) apply for
                        incubation?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Yes. Vignan TBI welcomes applications from external entrepreneurs
                            and startups across India. You do not need to be a student or
                            faculty member of Vignan University. Any innovator with a viable,
                            technology-driven startup idea is encouraged to apply.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 3: Incubation Program ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-rocket-takeoff"></i> Incubation Program
            </div>

            <div class="faq-item" id="faq-7">
                <div class="faq-question" onclick="toggleFAQ('faq-7')">
                    <span class="faq-question-text">7. What does the incubation program at Vignan TBI offer?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            The incubation program offers a comprehensive package of support:
                        </p>
                        <p>
                            <strong>Expert Mentorship</strong> – Guidance from industry
                            veterans, serial entrepreneurs, and domain specialists to help
                            navigate challenges at every stage.
                        </p>
                        <p>
                            <strong>Access to Grants &amp; Funding</strong> – Connections with
                            angel investors, venture capitalists, and government grant schemes
                            such as BIRAC, DST, and Startup India Seed Fund.
                        </p>
                        <p>
                            <strong>R&amp;D Support &amp; Labs</strong> – Access to
                            state-of-the-art laboratories and research facilities to develop
                            and test your product.
                        </p>
                        <p>
                            <strong>Networking Opportunities</strong> – Engagement with a
                            vibrant ecosystem of startups, investors, and mentors through
                            events, demo days, and conclaves.
                        </p>
                        <p>
                            <strong>Business Development</strong> – Support in marketing,
                            sales strategy, legal compliance, and strategic partnerships to
                            scale the business.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-8">
                <div class="faq-question" onclick="toggleFAQ('faq-8')">
                    <span class="faq-question-text">8. How long is the incubation period at Vignan TBI?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            The standard incubation period is 12 to 24 months, depending on
                            the startup's stage, sector, and growth milestones. Extensions may
                            be granted based on mutual agreement and demonstrated performance
                            against agreed targets.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-9">
                <div class="faq-question" onclick="toggleFAQ('faq-9')">
                    <span class="faq-question-text">9. Is there a fee for the incubation program?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI operates on a minimal fee model for co-working space
                            and basic facilities. The specific fee structure is discussed
                            during the selection and agreement process on a case-by-case
                            basis. In many instances, support is provided on an equity-free or
                            nominal-equity basis.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 4: Grants & Funding ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-cash-coin"></i> Grants &amp; Funding
            </div>

            <div class="faq-item" id="faq-10">
                <div class="faq-question" onclick="toggleFAQ('faq-10')">
                    <span class="faq-question-text">10. Does Vignan TBI provide funding to incubated startups?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI connects startups with angel investors, venture
                            capitalists, and government grant schemes. While TBI may offer
                            seed support in select cases, primary funding comes through its
                            investor and grant networks. TBI also facilitates participation in
                            external funding competitions and pitch events.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-11">
                <div class="faq-question" onclick="toggleFAQ('faq-11')">
                    <span class="faq-question-text">11. What government grants can startups access through Vignan
                        TBI?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Startups incubated at Vignan TBI can be guided to apply for
                            schemes including:
                        </p>
                        <p>
                            DST-NIDHI · BIRAC BIG Grant · MSME Innovation Schemes · Andhra
                            Pradesh State Startup Grants · Startup India Seed Fund Scheme
                            (SISFS) · Atal Innovation Mission (AIM) grants
                        </p>
                        <p>
                            The TBI team provides end-to-end guidance through the application,
                            documentation, and reporting process for each scheme.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-12">
                <div class="faq-question" onclick="toggleFAQ('faq-12')">
                    <span class="faq-question-text">12. Does Vignan TBI take equity from incubated startups?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Vignan TBI generally operates on a nominal or equity-free model
                            for infrastructure and basic support services. For specific
                            programs involving seed funding or co-development, equity terms
                            are discussed transparently during the on-boarding agreement.
                            There are no hidden clauses.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 5: Facilities ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-building-check"></i> Facilities
            </div>

            <div class="faq-item" id="faq-13">
                <div class="faq-question" onclick="toggleFAQ('faq-13')">
                    <span class="faq-question-text">13. What facilities are available for incubated startups?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Incubatees at Vignan TBI get access to: co-working desks and
                            private cabins · fully equipped conference rooms · fabrication and
                            prototyping lab · R&amp;D laboratories · high-speed internet
                            connectivity · library and research resources · administrative and
                            secretarial support — all within the Vignan's FSTR University
                            campus.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-14">
                <div class="faq-question" onclick="toggleFAQ('faq-14')">
                    <span class="faq-question-text">14. Is accommodation available for outstation entrepreneurs?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Yes. Outstation team members and entrepreneurs can access hostel
                            facilities on the Vignan's FSTR University campus at nominal
                            charges, subject to availability. This is particularly beneficial
                            for teams relocating from other cities or states.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 6: Application Process ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-clipboard-check"></i> Application Process
            </div>

            <div class="faq-item" id="faq-15">
                <div class="faq-question" onclick="toggleFAQ('faq-15')">
                    <span class="faq-question-text">15. How do I apply for incubation at Vignan TBI?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            You can apply online through the Vignan TBI portal. The
                            application process follows three steps:
                        </p>
                        <p>
                            <strong>Step 1 – Application Submission:</strong> Fill out the
                            online application form and upload your business plan or pitch
                            deck.
                        </p>
                        <p>
                            <strong>Step 2 – Screening &amp; Evaluation:</strong> The TBI team
                            reviews your submission and evaluates the idea on innovation,
                            feasibility, and market potential.
                        </p>
                        <p>
                            <strong>Step 3 – Pitch Presentation:</strong> Shortlisted
                            applicants are invited to present before the Selection Committee
                            for final approval.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-16">
                <div class="faq-question" onclick="toggleFAQ('faq-16')">
                    <span class="faq-question-text">16. What documents are required to apply?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            The following documents are typically required during the
                            application process:
                        </p>
                        <p>
                            Detailed business plan or pitch deck · Team profiles and resumes ·
                            Proof of concept or prototype details (if available) · Company
                            incorporation documents (if already registered) · Problem
                            statement, proposed solution, and target market overview
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-17">
                <div class="faq-question" onclick="toggleFAQ('faq-17')">
                    <span class="faq-question-text">17. How long does the selection process take?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            The complete selection process — from application submission to
                            final decision — generally takes 2 to 4 weeks, including document
                            screening, evaluation by the review panel, and the pitch
                            presentation before the Selection Committee.
                        </p>
                    </div>
                </div>
            </div>

            <!-- ════════════ SECTION 7: IP & Legal ════════════ -->
            <div class="faq-section-label">
                <i class="bi bi-shield-check"></i> IP &amp; Legal
            </div>

            <div class="faq-item" id="faq-18">
                <div class="faq-question" onclick="toggleFAQ('faq-18')">
                    <span class="faq-question-text">18. Does Vignan TBI assist with intellectual property (IP)
                        filing?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Yes. Vignan TBI provides guidance on patent filing, trademark
                            registration, and overall IP protection through its legal network
                            and tie-ups with the university's IP cell. Startups are strongly
                            encouraged to protect their innovations at the earliest stage of
                            development.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-19">
                <div class="faq-question" onclick="toggleFAQ('faq-19')">
                    <span class="faq-question-text">19. Who owns the IP developed during incubation at Vignan
                        TBI?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            The intellectual property developed by the startup team remains
                            entirely with the founders. Vignan TBI does not claim ownership of
                            any IP created during the incubation period, unless a specific
                            co-development or sponsored research agreement has been signed
                            between both parties.
                        </p>
                    </div>
                </div>
            </div>

            <div class="faq-item" id="faq-20">
                <div class="faq-question" onclick="toggleFAQ('faq-20')">
                    <span class="faq-question-text">20. Does Vignan TBI help with company registration and legal
                        compliance?</span>
                    <i class="bi bi-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <p>
                            Yes. TBI assists startups with guidance on company registration
                            (Private Limited, LLP, OPC), DPIIT Startup recognition, GST
                            registration, and general legal compliance. This support is
                            provided through the TBI's empanelled legal and financial
                            advisors.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <br class="hide-on-mobile">
<!-- footer -->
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
