<?php
  include 'link.php';
  if (isset($_SERVER['HTTP_USER_AGENT']) && stripos($_SERVER['HTTP_USER_AGENT'], 'Google Page Speed Insights') !== false) {
    // Send a 403 Forbidden header
    header('HTTP/1.1 403 Forbidden');
    exit("403 Forbidden: Access denied");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google Tag Manager --> <script> (function (w, d, s, l, i) { w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' }); var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f); })(window, document, 'script', 'dataLayer', 'GTM-P7FKP8ZW'); </script> <!-- End Google Tag Manager -->
    <style>
        button#pills-phd-tab {
            display: none;
        }

        div#accordion-containerDoctorateMobile {
            display: none;
        }

        .doctorate-prog-mob {
            display: none;
        }
    </style>
    <meta charset="utf-8">
    <title>ALARD University Legacy In Education since 1999</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta
        content="ALARD , Pune university, higher education Pune, undergraduate programs Pune, postgraduate courses Pune, engineering college Pune, management studies Pune, best universities in Pune, ALARD group Pune, B.Tech Pune, MBA Pune, pharmacy courses Pune, law college Pune, Pune universities, ALARD University admissions"
        name="keywords">
    <meta
        content="ALARD University Pune offers diverse undergraduate and postgraduate programs with a focus on holistic education, innovation, and research. Located in Pune, the university provides state-of-the-art facilities and a vibrant learning environment to shape future leaders."
        name="description">

    <!-- Favicon -->
    <link href="<?= LINK; ?>images/alard/logo/favicon.webp" loading="lazy" rel="icon">


    <!-- Icon Font Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/assets/owl.theme.default.min.css">  -->

     <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Preload JavaScript files -->
    <link href="https://static.zohocdn.com/forms/js/formstplivejs.5598e1e583c1d09fc270b76b7bc87fed.js" as="script">
    <link href="https://static.zohocdn.com/forms/js/formsselect.b9384dcadf2bc7b3816527891df599f6.js" as="script">
    <link href="https://static.zohocdn.com/forms/js/formsofthirdpartylivejs.44e2e575a610118280a724ae6837b339.js"
        as="script">
    <link href="https://static.zohocdn.com/forms/js/formslive.a18412a662b0ec06aad976efc699e409.js" as="script">
    <link href="https://static.zohocdn.com/forms/js/formscommonlive.edbb0f480ff95d2fca0876bafe97f584.js" as="script">
    <link href="https://static.zohocdn.com/forms/js/fullpageformlive.28b8ef0543efcce07f6740a28c3bdb4e.js" as="script">
    <!-- Preload CSS file -->
    <link href="https://static.zohocdn.com/forms/css/fullpageformlive.ba3234db3ad58efb04ca9b9ab008eb54.css" as="style">


    
    <!-- Preload the image -->
    <link href="images/alard/hero/1.webp" as="image" type="image/webp" />
    <link href="images/alard/hero/3.webp" as="image" type="image/webp" />
    <link rel="preload" as="image" href="images/alard/hero/4.webp" type="image/webp">

    <!-- Template Stylesheet -->
    <link href="<?= LINK; ?>css/style.css" rel="stylesheet">

    <link rel="preconnect" href="https://forms.zohopublic.in">

    <!-- Google Tag Manager -->
    <script>
        (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-P7FKP8ZW');
    </script>
    <!-- End Google Tag Manager --> 

</head>

<body>

    <!-- ======================================================================================================= -->
    <div class="container-fluid h_nav px-lg-5 sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg  navbar-light p-lg-0">
                <a href="" class="navbar-brand">
                    <img src="images/alard/logo/3.webp" class="hero_logo_01" loading="lazy"
                        alt="ALARD University Legacy In Education since 1999">
                </a>
                <a href="" class="btn c_btn  fw-normal d-lg-none" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">Enquire Now</a>
                <div class="collapse navbar-collapse justify-content-end align-items-center" id="navbarCollapse">
                    <div class="navbar-nav">
                        <a href="#about-us" class="nav-item nav-link">About Us</a>
                        <a href="#key-highlights" class="nav-item nav-link">Key Highlights</a>
                        <a href="#Program" class="nav-item nav-link">Programs</a>
                        <a href="#testimonals" class="nav-item nav-link">Testimonals</a>
                        <a href="#placement" class="nav-item nav-link">Placement</a>
                        <a href="#gallery" class="nav-item nav-link">Life@ALARD</a>
                        <div class="d-lg-block">
                            <a href="" class="btn c_btn py-2 px-3" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Enquire Now</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <div class="overflow-hidden">
        <!-- ======================================================================================================= -->
        <!-- Topbar End -->
        <section class="position-relative d-lg-block d-none hero_section" data-bs-toggle="modal"
            data-bs-target="#exampleModal">
            <img src="images/alard/hero/3.webp" class="img-fluid" alt="ALARD University Legacy In Education since 1999">
            <div class="container banner_text">
                <div class="row align-items-center">
                </div>
            </div>
        </section>
        <section class=" d-lg-none d-block position-relative hero_section" data-bs-toggle="modal"
            data-bs-target="#exampleModal">
            <div class="container">
                <div class="row px-0">
                    <!-- Display the image -->
                    <img src="images/alard/hero/4.webp" alt="Hero Image" class="hero_mobile px-0" />
                </div>
            </div>
        </section>

        <!---USP start--->
        <section class="px-lg-5 pt-2  ">
            <div class="container px-lg-0">
                <div class="row justify-content-center pt-3">
                    <?php
                    $b = array("Years Legacy in Education", "Publications", "Guaranteed Internships", "Industry MOUs");
                    $c = array( "25+", "750+", "100%", "300+");

                    for ($i=0; $i < count($b); $i++) {
                ?>
                    <div class="col-lg-3 col-6 pb-3 mb-4 d-grid ">
                        <div class="d-flex align-items-stretch   usp_01 bg-purple">
                            <div class=" ps-3">
                                <h6 class=" rank text-light fw-bold pb-4 "><?= $c[$i]; ?></h6>
                                <p class="text-light h4 "><?= $b[$i]; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php 
                }
                 ?>
                </div>
            </div>
        </section>
        <!-- ---------------------------------------------------------------------------------------------------- -->
        <!-- About Alard University -->
        <section class="">
            <div class="container bg-white  rounded-3 pt-3" id="about-us">
                <div class="row  py-4">
                    <div class="col-lg-8">
                        <div class="row pe-lg-5 justify-content-lg-between">
                            <div class="row align-items-center border-bottom_01">
                                <div class="col-lg-12 ">
                                    <h2 class="text-purple fw-normal mb-3 display-5 title">About <span
                                            style="color:#47143D">ALARD University </span> Pune
                                    </h2>
                                </div>
                                <div class="col-lg-5 mb-0 ">
                                    <h5 class="text-mute text-lg-end subtitle"></h5>
                                </div>
                            </div>
                            <p align="justify" class="pt-3">The genesis of ALARD took place in 1999 by the dynamic
                                leader Dr. L. R. Yadav. ALARD has grown significantly over the years and evolved into
                                ALARD University Pune has been a hub of quality education, research and innovation.
                                Located near the renowned Hinjawadi IT Park, officially known as Rajiv Gandhi Infotech
                                Park, home to fortune 500 companies and 300,000+ professionals, ALARD offers students
                                unmatched access to internships, industry exposure, and career opportunities. Hinjawadi
                                is the most happening place for world class companies in the world map.</p>
                            <p align="justify">Guided by its core values—Attitude, Leadership, Alertness, Readiness, and
                                Dedication—ALARD empowers students to become future leaders and entrepreneurs. Combining
                                a legacy of excellence with a modern learning approach, ALARD University Pune is where
                                ambition meets opportunity.</p>
                        </div>
                        <div class="row pe-lg-5 mt-md-5 mt-3  justify-content-lg-end justify-content-center">
                            <div class="col-lg-12 ">
                                <h2 class="text-purple fw-normal mb-4 display-6 title">Recognitions</h2>
                            </div>

                            <div class="row award_02">
                                <?php 
                                $a = array("2","3","4","1");
                                $b = array("UGC","PCI","IIRF","BCI");
                                for ($i=0; $i < count($a) ; $i++) { 
                                    # code...
                            ?>
                                <div class="col-lg-3 col-6 text-center mb-4 ">
                                    <div class="rounded-3 py-3 border box_shadow bg-yellow">
                                        <img src="images/alard/awards/<?= $a[$i];?>.webp" loading="lazy"
                                            class="img-fluid " alt="">
                                        <h6 class="content text-white pt-3"><?= $b[$i];?></h6>
                                    </div>
                                </div>
                                <?php 
                                }
                            ?>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-4 pb-3 pb-lg-0">
                        <div class="border rounded-3 text-center pt-3">
                            <div class="about_logo">
                                <img src="images/alard/logo/2.webp" loading="lazy" alt="">
                            </div>
                            <h4 class="border-purple_01">Admissions Open 2025</h4>
                            <?php
                         include 'form_01.php'
                         ;?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ------------------------------------------------------------------------------------------------------ -->
        <!-- ------------------------------------------------------------------------------------------------------ -->
        <section class="py-lg-5 py-5 " id="Program">
            <?php include 'program.php';?>
            <?php include 'programMobile.php';?>
        </section>
        <!-- ------------------------------------------------------------------------------------------------------ -->
         
        <section class="bg-purple" id="placement">
            <div class="container  py-5  ">
                <div class="row border-bottom_02 justify-content-end align-items-center">
                    <div class="col-lg-7">
                        <h2 class="text-light fw-normal mb-4 display-5 title">Placement Solutions, <br> Recruiter
                            Excellence
                        </h2>
                    </div>
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h5 class="text-light text-lg-end subtitle">Connecting skilled professionals with leading
                            employers through expert recruitment and placement services.
                        </h5>
                    </div>
                </div>
                <div class="row  justify-content-center text-center mb-90">
                    <?php
                    $a = array( "50", "6", "293","575");
                    $b = array("Highest Package","Average Package","Placement Companies","Internship Offers");
                    $d = array( "LPA", "LPA", "+","+");
                    $e = array( "1", "2", "3","4");
                    for ($i=0; $i < count($a); $i++) {
                ?>
                    <div class="col-lg-3 col-6 border_01 pt-4 ">
                        <img src="images/alard/placement/icons/<?= $e[$i];?>.webp" loading="lazy" class="" width="50px"
                            loading="lazy" alt="">
                        <div class=" pb-3">
                            <p class="text-light display-4">
                                <span class=" mb-0 fw-bold text-light counter-value"><?= $a[$i];?></span><?= $d[$i];?>
                            </p>
                            <p class="text-light"><?= $b[$i];?></p>
                        </div>
                    </div>
                    <?php
                } 
                ?>
                </div>
            </div>
        </section>

        

        <section class="py-5 ">
            <div class="container">
                <div class="row justify-content-center company">
                    <div class="col-md-12 pt-4 pb-2 shadow rounded-3 position-relative bg-white mt_10 ">

                        <div class="row placement_01  owl-carousel justify-content-center text-center">
                            <?php
                            
                            for ($i=1; $i < 21; $i++) {
                            ?>
                            <div class=" company_01  ">
                                <img src="images/alard/placement/<?= $i++;?>.webp" loading="lazy" class=""
                                    alt="Placement Companies">
                            </div>
                            <?php
                            } 
                            ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- ------------------------------------------------------------------------------------------------------ -->
        <!-- ---------------------------------------------------------------------------------------------------- -->
        <!-- Alard School of Engineering -->
        <section class="bg-grey px-3 py-lg-0 px-lg-0" id="about-alard">
            <div class="container rounded-3 bg-white  py-lg-5 py-4 px-4">
                <div class="row">
                    <div class="col-lg-6">
                        <img class="aboutAlardBg" src="images/alard/banners/about-alard01.webp" alt="">
                    </div>
                    <div class="col-lg-6 pt-4 pt-lg-0">
                        <h2 class="fw-normal mb-4 title_01">ALARD SCHOOL OF ENGINEERING & TECHNOLOGY</h2>
                        <p>Alard School of Engineering and Technology (ASET), is committed to
                            providing quality education to its students. Consistently striving to impart knowledge, ASET
                            emphasizes achieving excellence in technical education. Keeping in mind the current industry
                            standards, the School of Engineering and Technology maintains high standards in teaching,
                            learning, and research, grooming students to take on any challenge in the 21st century.</p>

                    </div>
                </div>
            </div>
        </section>
        <!-- ------------------------------------------------------------------------------------------------------- -->

        <!-- ------------------------------------------------------------------------------------------------------ -->
         
        <!---Program Highlights and Advantages start--->
        <section class="py-5 pb-lg-0 px-3 " id="key-highlights">
            <div class="container bg-white rounded-3 px-lg-5  pt-5 ">
                <div class="row align-item-center">
                    <div class="col-lg-7 ps-lg-0 pe-lg-4 order-2 order-lg-1 ">
                        <h2 class="text-purple fw-normal mb-4 display-5 title">Your Path to Success: Program Highlights
                            that Matters a lot</h2>

                        <!-- Row for the boxes -->
                        <div class="row your_path">
                            <!-- Box 1 -->
                            <div class="col-lg-6 col-sm-6 mb-4">
                                <div class=" border rounded py-4 p-3">
                                    <div class="d-lg-flex align-items-center">
                                        <img src="images/alard/highlights/1.webp" loading="lazy" class="your_path_img"
                                            alt="Project Based Learning">
                                        <h6 class="h4 text-light ps-lg-3 pt-3 pt-lg-0 ">Opportunity to participate in research initiatives</h6>
                                    </div>
                                </div>
                            </div>

                            <!-- Box 2 -->
                            <div class="col-lg-6 col-sm-6 mb-4">
                                <div class="border rounded  py-4 p-3 box_003">
                                    <div class="d-lg-flex align-items-center">
                                        <img src="images/alard/highlights/2.webp" loading="lazy" class="your_path_img"
                                            alt="Industry Connections">
                                        <h6 class="h4 text-purple ps-lg-3 pt-3 pt-lg-0 ">Strong network of industry connections</h6>
                                    </div>
                                </div>
                            </div>

                            <!-- Box 3 -->
                            <div class="col-lg-6 col-sm-6 mb-4 mb-sm-0 mb-lg-0">
                                <div class="border rounded p-3  py-4 box_003">
                                    <div class="d-lg-flex align-items-center">
                                        <img src="images/alard/highlights/3.webp" loading="lazy" class="your_path_img"
                                            alt="Portfolio Development">
                                        <h6 class="h4 text-purple ps-lg-3 pt-3 pt-lg-0 "> International collaborations, exchange programs</h6>
                                    </div>
                                </div>
                            </div>

                            <!-- Box 4 -->
                            <div class="col-lg-6 col-sm-6">
                                <div class="border rounded  py-4 p-3 keyhigh">
                                    <div class="d-lg-flex align-items-center">
                                        <img src="images/alard/highlights/4.webp" loading="lazy" class="your_path_img"
                                            alt="Career Opportunities">
                                        <h4 class="text-light ps-lg-3 pt-3 pt-lg-0 ">Highly qualified and dedicated teaching faculty </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 mb-5 mb-lg-0 order-1 order-lg-2 bg_applynew d-none d-md-block"
                        data-bgimg="images/alard/highlights/highlights.jpg">
                    </div>
                </div>
            </div>
        </section>

        <!-- ------------------------------------------------------------------------------------------------------ -->
        <section class="py-lg-5 pt-lg-5 px-3 ">
            <div class="container bg-white rounded-3 px-lg-5 px-3 pt-5">
                <div class="row align-items-center py-4">
                    <div class="col-lg-12">
                        <h2 class=" fw-normal text-purple display-5 title_01">How to Apply?</h2>
                    </div>
                    <img src="images/alard/steps/1.webp" class="img-fluid d-lg-block d-none" alt="">
                    <img src="images/alard/steps/2.webp" class="img-fluid d-block d-lg-none" alt="">
                </div>
            </div>
        </section>
        <!-- ------------------------------------------------------------------------------------------------------ -->
        <!-- ----------------------------------------------------------------------------------------------------------- -->
        <section class=" pb-lg-5 pb-sm-5 py-5 py-lg-0" id="testimonals">
            <div class="container bg-white rounded-3 py-5 ">
                <div class="row border-bottom justify-content-end align-items-center">
                    <div class="col-lg-7">
                        <h2 class="text-purple fw-normal mb-4 display-5 title">Discover Our Student’s Success Stories
                            and Their Thriving Careers!</h2>
                    </div>
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h5 class="text-mute text-lg-end subtitle">Discover the real-world impact of our education, From
                            our
                            students and learn about their thriving careers today!</h5>
                    </div>
                </div>
                <div class="row testimonals_01  owl-carousel pb-5">
                    <?php 
                                  $a = array(
                                    "Nagesh Shivanand Shewalkar",
                                    "Smita Dilip Pawar",
                                    "Rajesh Abhimanyu Walgude",
                                    "Harshada Prakash Lohar",
                                    "Mahesh Dahatonde",
                                    "Pankaj Sane", );
                                    
                                    $b = array(
                                    
                                    "I had a great experience
                                    at AUP. The professors were knowledgeable and passionate about their subjects, and they were always willing to help
                                    students who were struggling. Overall, I am grateful for the education I received at ASET and would highly recommend it
                                    to any aspiring engineer.",
                                    
                                    "I like the environment of AUP. Everything, the positive environment, Way of teaching,the
                                    teachers and the people. The faculty is really great and engaging with the students. In providing opportunities to
                                    realize self-development. Thanks to AUP Techers &amp; Staff.",
                                    
                                    "Learning was great at AUP. Got good practical exposure
                                    which helped me to start my own business. Thank you AUP.",
                                    
                                    "ASET is One of the best college in engineering. Very good
                                    environment and good experienced staff.",
                                    
                                    "I Mahesh Dahatonde, an alumnus of Alard college of
                                    Engineering and Management pune,from civil Engineering department 'I am incredibly grateful for the support and guidance
                                    I received from Alard college of Engineering .",
                                    
                                    "I Pankaj sane, an alumnus of ALARD college of Engineering and
                                    Management Pune, from civil Engineering department As a recent Civil Engineering graduate, I can confidently say that
                                    ALARD college of Engineering and Management played a pivotal role in shaping my academic and professional journey."
                                    
                                    );
                                    
                                    $c = array( "1", "2", "3", "4","5","6",);
                                    
                                    $d = array(
                                    "ENTC (2021-2022) ",
                                    "ENTC (2022-2023) ",
                                    "ENTC (2022-2023) ",
                                    "ENTC (2022-2023) ",
                                    "Civil Engineering",
                                    "Civil Engineering",
                                    );
                                  for ($i=0; $i < count($a) ; $i++) { 
                                ?>
                    <div class="col-lg-12  item testimonial-items  mb-4 item px-3">
                        <div class="row bg-white mt-4 pe-2">
                            <div class="col-lg-12 testimonals_02 bg-grey rounded-3 p-3">
                                <div class="pb-5">
                                    <p>"<?= $b[$i] ;?>"</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between data pb-3">
                                    <div class="pt-3">
                                        <img src="images/alard/testimonal/<?= $c[$i] ;?>.webp" loading="lazy"
                                            alt="<?= $a[$i] ;?>" alt="">
                                    </div>
                                    <div class="px-2 ">
                                        <h6 class="pt-3 mb-0 text-purple"><?= $a[$i] ;?></h6>
                                        <span class="fw-normal "><?= $d[$i] ;?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!-- ----------------------------------------------------------------------------------------------------------- -->


        <!--Scholarship-->
        <section id="scholarship" class="pb-lg-5 pb-sm-5" style="background-color: #F3F2F4;">
            <div class="container bg-white rounded-3 py-5">
                <!-- Section Title -->
                <div class="row border-bottom justify-content-between align-items-center mb-4">
                    <div class="col-lg-7">
                        <h2 class="text-purple fw-normal mb-4 display-5 title">Scholarships at ALARD University Pune
                        </h2>
                    </div>
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h5 class="text-muted text-lg-end subtitle">
                            Explore scholarships designed to empower excellence and support deserving students.
                        </h5>
                    </div>
                </div>

                <!-- Scholarship Section - Mobile -->
                <div class="row d-flex d-lg-none">
                    <?php 
                // Scholarship Data
                $scholarships = [
                    [
                        'title' => "DR. L. R. YADAV CHANCELLOR'S SCHOLARSHIP - A LEGACY OF EXCELLENCE",
                        'details' => [
                            "Top Scholar Award (100% Tuition Fee Waiver)",
                            "High Achievers Scholarship (75% Tuition Fee Waiver)",
                            "Academic Excellence Award (50% Tuition Fee Waiver)"
                        ]
                    ],
                    [
                        'title' => "School-Specific Scholarship (25% Tuition Fee Waiver)",
                        'details' => [
                            "School of Engineering & Technology (Innovators Scholarship) / (Women in Tech Scholarship)",
                            "School of Business Management (Entrepreneurial Spirit Award) / (Young Leaders Scholarship)",
                            "School of Pharmacy (Pharma Research Scholarship) / (Healthcare Service Scholarship)",
                            "School of Design (Creative Excellence Scholarship) / (Design for Change Scholarship)",
                            "School of Health & Biosciences (Future Healthcare Leader Award) / (Bioscience Innovation Scholarship)",
                            "School of Law (Justice for All Scholarship) (Human Rights Advocate Award)",
                            "School of Interdicilinary Research (Research Pioneers Scholarship) / (Knowledge Integration Award)"
                        ]
                        ],
                    [
                        'title' => "PROTSAHAN SCHOLARSHIP (20% Tuition Fee Waiver)",
                        'details' => [
                            "Financial Assistance Scholarship",
                            "Underprivileged Community Scholarship",
                            "Orphan Students"
                            ]
                    ],
                    [
                        'title' => "Special Scholarship (25% Tuition Fee Waiver)",
                        'details' => [
                            "Rakshak Scholarship",
                            "Khel Scholarship",
                            "Dhanyawaad Scholarship",
                            "Vicharo Ki Azadi Scholarship",
                            "Azadi Ki Sangharsh Scholarship"
                        ]
                        ],
                        [
                            'title' => "ALARD University Pune Scholarships for AUSET (25% Tuition Fee Waiver)",
                            'details' => []
                        ],
                        [
                            'title' => "Early Bird Scholarship (25% Tuition Fee Waiver)",
                            'details' => []
                        ],
                ];

                // Loop through Scholarships
                foreach ($scholarships as $scholarship) {
            ?>
                    <!-- Scholarship Card -->
                    <div class="col-lg-6 mb-4">
                        <div class="bg-light rounded-3 shadow-sm p-4 h-100">
                            <h4 class="text-purple mb-3"><?= $scholarship['title']; ?></h4>
                            <ul class="">
                                <?php 
                                foreach ($scholarship['details'] as $detail) {
                                    echo "<li>$detail</li>";
                                }
                            ?>
                            </ul>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <!-- Scholarship Section - Desktop -->
                <div class="row d-none d-lg-flex">
                    <?php 
                // Scholarship Data
                $scholarships = [
                    [
                        'title' => "DR. L. R. YADAV CHANCELLOR'S SCHOLARSHIP - A LEGACY OF EXCELLENCE",
                        'details' => [
                            "Top Scholar Award (100% Tuition Fee Waiver)",
                            "High Achievers Scholarship (75% Tuition Fee Waiver)",
                            "Academic Excellence Award (50% Tuition Fee Waiver)"
                        ]
                    ],
                    [
                        'title' => "School-Specific Scholarship (25% Tuition Fee Waiver)",
                        'details' => [
                            "School of Engineering & Technology (Innovators Scholarship) / (Women in Tech Scholarship)",
                            "School of Business Management (Entrepreneurial Spirit Award) / (Young Leaders Scholarship)",
                            "School of Pharmacy (Pharma Research Scholarship) / (Healthcare Service Scholarship)",
                            "School of Design (Creative Excellence Scholarship) / (Design for Change Scholarship)",
                            "School of Health & Biosciences (Future Healthcare Leader Award) / (Bioscience Innovation Scholarship)",
                            "School of Law (Justice for All Scholarship) (Human Rights Advocate Award)",
                            "School of Interdicilinary Research (Research Pioneers Scholarship) / (Knowledge Integration Award)"
                        ]
                        ],
                    [
                        'title' => "PROTSAHAN SCHOLARSHIP (20% Tuition Fee Waiver)",
                        'details' => [
                            "Financial Assistance Scholarship",
                            "Underprivileged Community Scholarship",
                            "Orphan Students"
                            ]
                    ],
                    [
                        'title' => "Special Scholarship (25% Tuition Fee Waiver)",
                        'details' => [
                            "Rakshak Scholarship",
                            "Khel Scholarship",
                            "Dhanyawaad Scholarship",
                            "Vicharo Ki Azadi Scholarship",
                            "Azadi Ki Sangharsh Scholarship"
                        ]
                        ],
                        [
                            'title' => "ALARD University Pune Scholarships for AUSET (25% Tuition Fee Waiver)",
                            'details' => []
                        ],
                        [
                            'title' => "Early Bird Scholarship (25% Tuition Fee Waiver)",
                            'details' => []
                        ],
                ];

                // Loop through Scholarships
                foreach ($scholarships as $scholarship) {
                ?>
                    <!-- Scholarship Card -->
                    <div class="col-lg-6 mb-4">
                        <div class="bg-light rounded-3 shadow-sm p-4 h-100">
                            <h4 class="text-purple mb-3"><?= $scholarship['title']; ?></h4>
                            <ul class="scholarship-details">
                                <?php 
                                    foreach ($scholarship['details'] as $index => $detail) {
                                        // Display the first three lines by default
                                        $hiddenClass = $index > 2 ? 'd-none' : '';
                                        echo "<li class='$hiddenClass'>$detail</li>";
                                    }
                                ?>
                            </ul>
                            <?php if (count($scholarship['details']) > 3): ?>
                            <!-- View More/Less Button -->
                            <button class="btn btn-link p-0 view-more-btn" onclick="toggleDetails(this)">View
                                More</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php 
                } 
                ?>
                    <script>
                        function toggleDetails(button) {
                            const details = button.previousElementSibling.querySelectorAll('.d-none');
                            if (details.length > 0) {
                                details.forEach(detail => detail.classList.remove('d-none'));
                                button.textContent = "View Less";
                            } else {
                                const allDetails = button.previousElementSibling.querySelectorAll('li');
                                allDetails.forEach((detail, index) => {
                                    if (index > 2) detail.classList.add('d-none');
                                });
                                button.textContent = "View More";
                            }
                        }
                    </script>

                </div>
            </div>
        </section>




        <!--End-->

        <!-- ------------------------------------------------------------------------------------------------------------------ -->
 
        <section class=" py-5 py-lg-0 pb-lg-5 rounded-0 ">
            <div class="container mt-3 mt-lg-0 px-lg-2">
                <div class="row rounded-3 bg-purple">
                    <!-- ============== background image for pc ============= -->
                    <div class="col-lg-6  d-lg-block d-none  bg_apply " data-bgimg="images/alard/banners/tagline.webp"
                        alt="Unlock your potential at ALARD University now!">
                    </div>
                    <!-- ============== image for mobile ============= -->
                    <div class="col-lg-6 d-lg-none px-0">
                        <img src="images/alard/banners/tagline.webp" class="unlock_01"
                            alt="Unlock your potential at ALARD University now!" loading="lazy" alt="">
                    </div>

                    <div class="col-lg-6  py-5 px-lg-5">
                        <div class="py-lg-5 text-lg-end">
                        <h2 class=" text-light fw-normal mb-4 display-5 title_01">हम अलग हैं, <br> हम ALARD हैं</h2>
                            <a class="btn c_btn ms-md-4 py-2 px-4 fs-6 fw-bold" type="button" data-bs-toggle="modal"
                                data-bs-target="#exampleModal" style="border: 1px solid #fff">Apply Now&nbsp;
                                <i aria-hidden="true" class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ----------------------------------------------------------------------------------------------------------- -->
                 <!-- ------------------------------------------------------------------------------------------------------------------ -->
                 <section class=" pb-5 pt-lg-0 px-3 " id="gallery">
            <div class="container bg-white rounded-3 px-lg-5 px-3 pt-5">
                <div class="row border-bottom_01 justify-content-end align-items-center">
                    <div class="col-lg-7">
                        <h2 class="text-purple fw-normal mb-4 display-5 title">Life@ALARD: Where Learning Meets Living
                        </h2>
                    </div>
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h5 class="text-mute text-lg-end subtitle">Where Every Day is a New Experience!</h5>
                    </div>
                </div>
                <div class="row py-5 gallary">
                    <div class="col-lg-4">
                        <div class=" gallary_01  owl-carousel">
                            <?php 
                            $a = array("1","2","3","4","5","6");
                            for ($i=0; $i < count($a) ; $i++) { 
                        ?>
                            <img src="images/alard/gallary/one/<?= $a[$i] ;?>.webp" loading="lazy"
                                class="img-fluid rounded-3 one" alt="Life@ALARD">
                            <?php } ?>
                        </div>
                        <div class="bg-purple text-center rounded-3 py-3 mt-2">
                            <h6 class="text-white">CULTURAL ACTIVITIES</h6>
                        </div>
                    </div>
                    <div class="col-lg-4 py-5 py-lg-0 position-relative">
                        <div class=" gallary_01  owl-carousel">
                            <?php 
                            $a = array("1","2","3","4","5");
                            for ($i=0; $i < count($a) ; $i++) { 
                        ?>
                            <img src="images/alard/gallary/<?= $a[$i] ;?>.webp" loading="lazy"
                                class="img-fluid rounded-3 two" alt="Life@ALARD">
                            <?php } ?>
                        </div>
                        <!-- <div class="learning_001 text-center">
                                <p class="text-dark w-100 fw-bold py-1 mb-0">ACADEMIC SPOTLIGHT</p>
                            </div> -->
                    </div>
                    <div class="col-lg-4">
                        <div class="bg-purple text-center rounded-3 py-3 mb-2">
                            <h6 class="text-white">SPORTS HUB</h6>
                        </div>
                        <div class=" gallary_01  owl-carousel">
                            <?php 
                                $a = array("1","2","3","4","5","6","7");
                                for ($i=0; $i < count($a) ; $i++) { 
                            ?>
                            <img src="images/alard/gallary/two/<?= $a[$i] ;?>.webp" loading="lazy"
                                class="img-fluid rounded-3 one" alt="Life@ALARD">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-md-12 pt-3">
                        <div class="text-center">
                            <a href="" class="btn c_btn  py-2 px-3" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">Enquire Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ------------------------------------------------------------------------------------------------------------------ -->
        <!-- ----------------------------------------------------------------------------------------------------------- -->

        <!-- ------------------------------------------------------------------------------------------------------------------ -->
        <!-- <section class="mb-5">
            <div class="container px-lg-0">
                <div class="row px-0">
                    <div class="col-lg-6 form_03 d-none d-lg-block" data-bgimg="images/alard/banners/2.webp"></div>

                    <div class="col-lg-6 d-lg-none px-0">
                        <img src="images/alard/banners/2.webp" class="form_img_01" loading="lazy"
                            alt="college student of alard">
                    </div>
                    <div class="col-lg-6 bg-white form_bg_01 ">
                        <div class="text-center mt-4">
                            <h2 class="text-purple fw-normal mb-4 display-6 title">Enquire Now</h2>
                        </div>
                        <?php /*include 'form_01.php';*/ ?>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- ------------------------------------------------------------------------------------------------------------------ -->

        <?php include 'footer.php';?>

        <a href="#Program" class="btn c_btn rounded-pill d-md-none px-4 left_button">Programs</a>
        <button type="button" class="btn c_btn  px-4 right_button " data-bs-toggle="modal"
            data-bs-target="#exampleModal">Apply Now</button>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog p-0">
                <div class="modal-content ">
                    <div class="modal-header">
                        <div class="modalLogo d-flex flex-column justify-content-center align-items-center">
                            <img src="images/alard/logo/3.webp" loading="lazy" alt="">
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <?php include 'form_01.php';?>
                    </div>
                </div>
            </div>
        </div>

        <!-- JavaScript Libraries -->


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <script src="lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="js/main.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        <script src="js/formstplivejs.5598e1e583c1d09fc270b76b7bc87fed.js"></script>
        <script src="https://forms.zohopublic.com/form/script.js" async></script>
        <script>
            $('[data-bgimg]').each(function () {
                $(this).css('background-image', 'url(' + $(this).data('bgimg') + ')')
            })
        </script>

        <script type="text/javascript">
            function ZFLead() {}
            ZFLead.utmPValObj = ZFLead.utmPValObj || {};
            ZFLead.utmPNameArr = new Array('utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content');
            ZFLead.prototype.zfutm_getLeadVal = function (pName) {
                var qStr = '';
                try {
                    qStr = window.top.location.search.substring(1);
                } catch (e) {
                    qStr = '';
                }
                var pNameTemp = pName + '=';
                var pValue = '';
                if (typeof qStr !== "undefined" && qStr !== null && qStr.length > 0) {
                    var begin = qStr.indexOf(pNameTemp);
                    if (begin != -1) {
                        begin = begin + pNameTemp.length;
                        end = qStr.indexOf('&', begin);
                        if (end == -1) {
                            end = qStr.length;
                        }
                        pValue = decodeURIComponent(qStr.substring(begin, end));
                    }
                }
                if (pValue == undefined || pValue == '') {
                    pValue = this.zfutm_gC(pName);
                }
                return pValue;
            };
            ZFLead.prototype.zfutm_sC = function (paramName, path, domain, secure) {
                var value = ZFLead.utmPValObj[paramName];
                if (typeof value !== "undefined" && value !== null) {
                    var cookieStr = paramName + "=" + encodeURIComponent(value);
                    var exdate = new Date();
                    exdate.setDate(exdate.getDate() + 7);
                    cookieStr += "; expires=" + exdate.toGMTString();
                    cookieStr += "; path=/";
                    if (domain) {
                        cookieStr += "; domain=" + encodeURIComponent(domain);
                    }
                    if (secure) {
                        cookieStr += "; secure";
                    }
                    document.cookie = cookieStr;
                }
            };
            ZFLead.prototype.zfutm_ini = function () {
                for (var i = 0; i < ZFLead.utmPNameArr.length; i++) {
                    var zf_pN = ZFLead.utmPNameArr[i];
                    var zf_pV = this.zfutm_getLeadVal(zf_pN);
                    if (typeof zf_pV !== "undefined" && zf_pV !== null) {
                        ZFLead.utmPValObj[zf_pN] = zf_pV;
                    }
                }
                for (var pkey in ZFLead.utmPValObj) {
                    this.zfutm_sC(pkey);
                }
            };
            ZFLead.prototype.zfutm_gC = function (cookieName) {
                var cookieArr = document.cookie.split('; ');
                for (var i = 0; i < cookieArr.length; i++) {
                    var cookieVals = cookieArr[i].split('=');
                    if (cookieVals[0] === cookieName && cookieVals[1]) {
                        return decodeURIComponent(cookieVals[1]);
                    }
                }
            };
            ZFLead.prototype.zfutm_gC_enc = function (cookieName) {
                var cookieArr = document.cookie.split('; ');
                for (var i = 0; i < cookieArr.length; i++) {
                    var cookieVals = cookieArr[i].split('=');
                    if (cookieVals[0] === cookieName && cookieVals[1]) {
                        return cookieVals[1];
                    }
                }
            };
            ZFLead.prototype.zfutm_iframeSprt = function () {
                var zf_frame = document.getElementsByTagName("iframe");
                for (var i = 0; i < zf_frame.length; ++i) {
                    if ((zf_frame[i].src).indexOf('formperma') > 0) {
                        var zf_src = zf_frame[i].src;
                        for (var prmIdx = 0; prmIdx < ZFLead.utmPNameArr.length; prmIdx++) {
                            var utmPm = ZFLead.utmPNameArr[prmIdx];
                            var utmVal = this.zfutm_gC_enc(ZFLead.utmPNameArr[prmIdx]);
                            if (typeof utmVal !== "undefined") {
                                if (zf_src.indexOf('?') > 0) {
                                    zf_src = zf_src + '&' + utmPm + '=' + utmVal;
                                } else {
                                    zf_src = zf_src + '?' + utmPm + '=' + utmVal;
                                }
                            }
                        }
                        if (zf_frame[i].src.length < zf_src.length) {
                            zf_frame[i].src = zf_src;
                        }
                    }
                }
            };
            ZFLead.prototype.zfutm_DHtmlSprt = function () {
                var zf_formsArr = document.forms;
                for (var frmInd = 0; frmInd < zf_formsArr.length; frmInd++) {
                    var zf_form_act = zf_formsArr[frmInd].action;
                    if (zf_form_act && zf_form_act.indexOf('formperma') > 0) {
                        for (var prmIdx = 0; prmIdx < ZFLead.utmPNameArr.length; prmIdx++) {
                            var utmPm = ZFLead.utmPNameArr[prmIdx];
                            var utmVal = this.zfutm_gC(ZFLead.utmPNameArr[prmIdx]);
                            if (typeof utmVal !== "undefined") {
                                var fieldObj = zf_formsArr[frmInd][utmPm];
                                if (fieldObj) {
                                    fieldObj.value = utmVal;
                                }
                            }
                        }
                    }
                }
            };
            ZFLead.prototype.zfutm_jsEmbedSprt = function (id) {
                document.getElementById('zforms_iframe_id').removeAttribute("onload");
                var jsEmbdFrm = document.getElementById("zforms_iframe_id");
                var embdSrc = jsEmbdFrm.src;
                for (var prmIdx = 0; prmIdx < ZFLead.utmPNameArr.length; prmIdx++) {
                    var utmPm = ZFLead.utmPNameArr[prmIdx];
                    var utmVal = this.zfutm_gC_enc(ZFLead.utmPNameArr[prmIdx]);
                    if (typeof utmVal !== "undefined") {
                        if (embdSrc.indexOf('?') > 0) {
                            embdSrc = embdSrc + '&' + utmPm + '=' + utmVal;
                        } else {
                            embdSrc = embdSrc + '?' + utmPm + '=' + utmVal;
                        }
                    }
                }
                jsEmbdFrm.src = embdSrc;
            };
            var zfutm_zfLead = new ZFLead();
            zfutm_zfLead.zfutm_ini();
            if (document.readyState == "complete") {
                zfutm_zfLead.zfutm_iframeSprt();
                zfutm_zfLead.zfutm_DHtmlSprt();
            } else {
                window.addEventListener('load', function () {
                    zfutm_zfLead.zfutm_iframeSprt();
                    zfutm_zfLead.zfutm_DHtmlSprt();
                }, false);
            }
        </script>
</body>

</html>