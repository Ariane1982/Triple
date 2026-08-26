<?php
// about.php
// Frontend-ready page.
// All content can later be replaced with database values.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Learn about Triple Guest House, our story, team, values and commitment to exceptional hospitality.">

    <title>About Us | Triple Guest House</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- ABOUT CSS -->
    <link rel="stylesheet" href="css/about.css">
</head>

<body>

<?php require_once "includes/navbar.php"; ?>

<!-- =====================================================
     PAGE HERO
===================================================== -->

<section class="page-hero">

    <div class="page-hero-content">

        <span class="page-hero-label">
            DISCOVER TRIPLE
        </span>

        <h1>About Us</h1>

        <p>
            Discover the story, people and values behind
            Triple Guest House and the experience we create
            for every guest.
        </p>

        <div class="breadcrumb">

            <a href="index.php">Home</a>

            <span>/</span>

            <span>About Us</span>

        </div>

    </div>

</section>


<!-- =====================================================
     OUR STORY
===================================================== -->

<section class="section story">

    <div class="container story-grid">

        <div class="story-images">

            <img src="images/1.jfif"
                 class="story-main-image"
                 alt="Triple Guest House">

            <img src="images/8.jfif"
                 class="story-small-image"
                 alt="Triple Guest House Room">

        </div>

        <div class="story-content">

            <span class="section-label">
                OUR STORY
            </span>

            <h2 class="section-title">
                Hospitality With
                <span>Heart.</span>
            </h2>

            <p>
                Triple Guest House was created with a simple
                idea: to provide guests with a comfortable,
                peaceful and welcoming place to stay.
            </p>

            <p>
                We believe that a guest house should feel like
                more than a room for the night. It should be a
                place where guests feel welcomed, cared for and
                able to truly relax.
            </p>

            <p>
                From comfortable accommodation to our wellness
                services, every part of the Triple experience
                is designed around comfort and genuine
                hospitality.
            </p>

            <div class="story-signature">

                <div class="signature-line"></div>

                <span>
                    The Triple Guest House Team
                </span>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     STATS
===================================================== -->

<section class="stats">

    <div class="container stats-grid">

        <div class="stat">
            <strong>10+</strong>
            <span>Comfortable Rooms</span>
        </div>

        <div class="stat">
            <strong>24/7</strong>
            <span>Guest Support</span>
        </div>

        <div class="stat">
            <strong>100%</strong>
            <span>Hospitality</span>
        </div>

        <div class="stat">
            <strong>2</strong>
            <span>Wellness Services</span>
        </div>

    </div>

</section>


<!-- =====================================================
     MISSION & VISION
===================================================== -->

<section class="section mission">

    <div class="container">

        <div class="mission-heading">

            <span class="section-label">
                WHAT DRIVES US
            </span>

            <h2 class="section-title">
                Our Mission &
                <span>Vision.</span>
            </h2>

            <p class="section-text">
                We are committed to creating a hospitality
                experience where comfort, care and quality
                come together.
            </p>

        </div>

        <div class="mission-grid">

            <div class="mission-card">

                <div class="mission-icon">
                    <i class="fa-solid fa-bullseye"></i>
                </div>

                <h3>Our Mission</h3>

                <p>
                    To provide comfortable accommodation,
                    warm hospitality and meaningful wellness
                    experiences that make every guest feel
                    welcomed, relaxed and valued.
                </p>

            </div>

            <div class="mission-card">

                <div class="mission-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>

                <h3>Our Vision</h3>

                <p>
                    To become a trusted hospitality destination
                    known for exceptional service, peaceful
                    accommodation and memorable guest
                    experiences.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     VALUES
===================================================== -->

<section class="section values">

    <div class="container">

        <div class="values-heading">

            <div>

                <span class="section-label">
                    OUR VALUES
                </span>

                <h2 class="section-title">
                    What We
                    <span>Believe.</span>
                </h2>

            </div>

            <p class="section-text">
                These principles guide how we welcome,
                serve and care for our guests.
            </p>

        </div>

        <div class="values-grid">

            <div class="value-card">

                <div class="value-number">01</div>

                <h3>Genuine Hospitality</h3>

                <p>
                    Every guest deserves to feel welcomed,
                    respected and cared for from arrival
                    to departure.
                </p>

            </div>

            <div class="value-card">

                <div class="value-number">02</div>

                <h3>Comfort</h3>

                <p>
                    We focus on creating clean, comfortable
                    and peaceful spaces where guests can
                    truly rest.
                </p>

            </div>

            <div class="value-card">

                <div class="value-number">03</div>

                <h3>Excellence</h3>

                <p>
                    We continuously improve our service and
                    facilities to provide a better guest
                    experience.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     WELLNESS
===================================================== -->

<section class="section wellness">

    <div class="container wellness-grid">

        <div class="wellness-image-wrapper">

            <img src="images/4.jfif"
                 class="wellness-image"
                 alt="Triple Guest House Sauna">

        </div>

        <div class="wellness-content">

            <span class="section-label">
                WELLNESS
            </span>

            <h2 class="section-title">
                Your Stay Should
                <span>Refresh You.</span>
            </h2>

            <p class="section-text">
                At Triple Guest House, relaxation is an
                important part of the experience. Our sauna
                and massage services give guests an opportunity
                to slow down, relax and take care of themselves.
            </p>

            <div class="wellness-features">

                <div class="wellness-feature">
                    <i class="fa-solid fa-check"></i>
                    <span>Sauna Experience</span>
                </div>

                <div class="wellness-feature">
                    <i class="fa-solid fa-check"></i>
                    <span>Massage Services</span>
                </div>

                <div class="wellness-feature">
                    <i class="fa-solid fa-check"></i>
                    <span>Peaceful Environment</span>
                </div>

                <div class="wellness-feature">
                    <i class="fa-solid fa-check"></i>
                    <span>Personal Relaxation</span>
                </div>

            </div>

            <a href="booking.php" class="cta-btn">
                Book Your Experience
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- =====================================================
     OUR TEAM
===================================================== -->

<section class="section team">

    <div class="container">

        <div class="team-heading">

            <span class="section-label">
                MEET THE PEOPLE
            </span>

            <h2 class="section-title">
                Our
                <span>Team.</span>
            </h2>

            <p class="section-text">
                Behind every great guest experience is a team
                that cares. Meet the people dedicated to making
                your stay comfortable and memorable.
            </p>

        </div>


        <div class="team-grid">


            <!-- TEAM MEMBER 1 -->

            <article class="team-card">

                <div class="team-image">

                    <img src="images/team-1.jpg"
                         alt="Mugisha Lea">

                    <div class="team-social">

                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                    </div>

                </div>

                <div class="team-info">

                    <h3>MUGISHA LEA</h3>

                    <span>General Manager</span>

                    <p>
                        Leading the Triple team with a focus
                        on quality hospitality and exceptional
                        guest experiences.
                    </p>

                </div>

            </article>


            <!-- TEAM MEMBER 2 -->

            <article class="team-card">

                <div class="team-image">

                    <img src="images/team-2.jpg"
                         alt="Mukamana Josiane">

                    <div class="team-social">

                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                    </div>

                </div>

                <div class="team-info">

                    <h3>MUKAMANA JOSIANE</h3>

                    <span>Guest Relations</span>

                    <p>
                        Dedicated to making every guest feel
                        welcomed, comfortable and well cared for.
                    </p>

                </div>

            </article>


            <!-- TEAM MEMBER 3 -->

            <article class="team-card">

                <div class="team-image">

                    <img src="images/team-3.jpg"
                         alt="Ndahimana Claire">

                    <div class="team-social">

                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                    </div>

                </div>

                <div class="team-info">

                    <h3>NDAHIMANA CLAIRE</h3>

                    <span>Wellness Specialist</span>

                    <p>
                        Helping guests relax and enjoy a
                        refreshing wellness experience.
                    </p>

                </div>

            </article>


        </div>

    </div>

</section>


<!-- =====================================================
     GUEST EXPERIENCE
===================================================== -->

<section class="section experience">

    <div class="container">

        <div class="experience-heading">

            <span class="section-label">
                THE TRIPLE EXPERIENCE
            </span>

            <h2 class="section-title">
                Made For
                <span>You.</span>
            </h2>

        </div>

        <div class="experience-grid">

            <div class="experience-card">

                <div class="experience-icon">
                    <i class="fa-solid fa-bed"></i>
                </div>

                <h3>Rest</h3>

                <p>
                    Comfortable accommodation designed
                    to give you the rest you deserve.
                </p>

            </div>

            <div class="experience-card">

                <div class="experience-icon">
                    <i class="fa-solid fa-spa"></i>
                </div>

                <h3>Relax</h3>

                <p>
                    Enjoy our sauna and massage services
                    and take time to recharge.
                </p>

            </div>

            <div class="experience-card">

                <div class="experience-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <h3>Feel At Home</h3>

                <p>
                    Experience genuine hospitality in
                    a welcoming and peaceful environment.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     CTA
===================================================== -->

<section class="cta">

    <div class="container">

        <span class="section-label">
            WE WOULD LOVE TO WELCOME YOU
        </span>

        <h2>
            Your Story With Triple
            Starts Here.
        </h2>

        <p>
            Come experience comfort, hospitality and
            relaxation for yourself.
        </p>

        <a href="booking.php" class="cta-btn">
            Book Your Stay
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="container footer-grid">

        <div class="footer-brand">

            <a href="index.php" class="footer-logo">
                <img src="images/logo.jpeg"
                     alt="Triple Guest House Logo">
            </a>

            <p>
                Comfort, hospitality and relaxation.
                Your peaceful stay starts here.
            </p>

            <div class="socials">

                <a href="#" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#" aria-label="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <a href="#" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>

            </div>

        </div>


        <div>

            <h3 class="footer-title">
                Quick Links
            </h3>

            <div class="footer-links">

                <a href="index.php">Home</a>

                <a href="about.php">About Us</a>

                <a href="gallery.php">Gallery</a>

                <a href="contact.php">Contact Us</a>

                <a href="booking.php">Book Now</a>

            </div>

        </div>


        <div>

            <h3 class="footer-title">
                Services
            </h3>

            <div class="footer-links">

                <a href="index.php#rooms">
                    Accommodation
                </a>

                <a href="index.php#wellness">
                    Sauna
                </a>

                <a href="index.php#wellness">
                    Massage
                </a>

                <a href="booking.php">
                    Reservations
                </a>

            </div>

        </div>


        <div class="footer-contact">

            <h3 class="footer-title">
                Contact
            </h3>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                <span>Rwanda</span>
            </p>

            <p>
                <i class="fa-solid fa-phone"></i>
                <span>+250 784 599 080</span>
            </p>

            <p>
                <i class="fa-solid fa-envelope"></i>
                <span>info@tripleguesthouse.com</span>
            </p>

        </div>

    </div>


    <div class="footer-bottom">

        © 2026 Triple Guest House.
        All Rights Reserved.

    </div>

</footer>


<!-- =====================================================
     WHATSAPP
===================================================== -->

<a href="https://wa.me/250784599080"
   class="whatsapp"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with Triple Guest House on WhatsApp">

    <i class="fa-brands fa-whatsapp"></i>

</a>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

const navbar = document.getElementById("navbar");

window.addEventListener("scroll", function () {

    if (window.scrollY > 80) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }

});


const menuBtn = document.getElementById("menuBtn");
const navLinks = document.getElementById("navLinks");

menuBtn.addEventListener("click", function () {

    navLinks.classList.toggle("mobile-open");

    const icon = menuBtn.querySelector("i");

    if (navLinks.classList.contains("mobile-open")) {
        icon.classList.remove("fa-bars");
        icon.classList.add("fa-xmark");
    } else {
        icon.classList.remove("fa-xmark");
        icon.classList.add("fa-bars");
    }

});


document.querySelectorAll(".nav-links a").forEach(function (link) {

    link.addEventListener("click", function () {
        navLinks.classList.remove("mobile-open");

        const icon = menuBtn.querySelector("i");
        icon.classList.remove("fa-xmark");
        icon.classList.add("fa-bars");
    });

});

</script>

</body>
</html>