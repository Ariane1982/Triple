<?php
// Triple Guest House
// Home Page
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Triple Guest House - Comfortable accommodation, warm hospitality, sauna and massage.">

    <title>Triple Guest House | Home</title>


    <!-- GOOGLE FONTS -->
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/index.css">

</head>


<body>


<?php require_once "includes/navbar.php"; ?>



<!-- =====================================================
     HERO SLIDER
===================================================== -->

<section class="hero">


    <!-- SLIDE 1 -->

    <div class="slide active"
         style="background-image:url('images/a.webp');">

        <div class="slide-overlay"></div>

        <div class="container hero-content">

            <span class="hero-small">
                WELCOME TO TRIPLE GUEST HOUSE
            </span>

            <h1 class="hero-title">

                A Place To Rest.<br>

                A Place To Feel
                <span>At Home.</span>

            </h1>

            <p class="hero-description">

                Experience comfort, warm hospitality
                and peaceful relaxation in a beautiful
                environment.

            </p>

            <div class="hero-buttons">

                <a href="booking.php"
                   class="btn btn-green">

                    Book Your Stay

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="about.php"
                   class="btn btn-outline">

                    Discover More

                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 2 -->

    <div class="slide"
         style="background-image:url('images/2.jfif');">

        <div class="slide-overlay"></div>

        <div class="container hero-content">

            <span class="hero-small">
                RELAX • REFRESH • RECONNECT
            </span>

            <h1 class="hero-title">

                Relax Your Body.<br>

                Refresh Your
                <span>Mind.</span>

            </h1>

            <p class="hero-description">

                Enjoy our sauna and massage experiences
                designed to make your stay even more special.

            </p>

            <div class="hero-buttons">

                <a href="#wellness"
                   class="btn btn-green">

                    Explore Wellness

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="booking.php"
                   class="btn btn-outline">

                    Book Now

                </a>

            </div>

        </div>

    </div>


    <!-- SLIDE 3 -->

    <div class="slide"
         style="background-image:url('images/3.jfif');">

        <div class="slide-overlay"></div>

        <div class="container hero-content">

            <span class="hero-small">
                COMFORT • HOSPITALITY • WELLNESS
            </span>

            <h1 class="hero-title">

                Your Comfortable<br>

                Stay Starts
                <span>Here.</span>

            </h1>

            <p class="hero-description">

                Discover a welcoming guest house created
                for unforgettable stays.

            </p>

            <div class="hero-buttons">

                <a href="#rooms"
                   class="btn btn-green">

                    Explore Rooms

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="booking.php"
                   class="btn btn-outline">

                    Book Now

                </a>

            </div>

        </div>

    </div>


    <!-- PREVIOUS -->

    <button class="hero-arrow hero-prev"
            id="heroPrev"
            type="button"
            aria-label="Previous slide">

        <i class="fa-solid fa-chevron-left"></i>

    </button>


    <!-- NEXT -->

    <button class="hero-arrow hero-next"
            id="heroNext"
            type="button"
            aria-label="Next slide">

        <i class="fa-solid fa-chevron-right"></i>

    </button>


    <!-- DOTS -->

    <div class="hero-dots">

        <button class="hero-dot active"
                type="button"
                data-slide="0"
                aria-label="Slide 1">
        </button>

        <button class="hero-dot"
                type="button"
                data-slide="1"
                aria-label="Slide 2">
        </button>

        <button class="hero-dot"
                type="button"
                data-slide="2"
                aria-label="Slide 3">
        </button>

    </div>

</section>



<!-- =====================================================
     BOOKING BAR
===================================================== -->

<section class="booking-bar">

    <div class="container">

        <div class="booking-box">


            <div class="booking-field">

                <label>
                    Check In
                </label>

                <strong>
                    Select Date
                </strong>

            </div>


            <div class="booking-field">

                <label>
                    Check Out
                </label>

                <strong>
                    Select Date
                </strong>

            </div>


            <div class="booking-field">

                <label>
                    Guests
                </label>

                <strong>
                    2 Adults
                </strong>

            </div>


            <div class="booking-field">

                <label>
                    Room
                </label>

                <strong>
                    Select Room
                </strong>

            </div>


            <button class="booking-submit"
                    type="button"
                    onclick="window.location.href='booking.php'">

                Check Availability

            </button>

        </div>

    </div>

</section>



<!-- =====================================================
     WELCOME
===================================================== -->

<section class="section">

    <div class="container welcome-grid">


        <div class="welcome-image">

            <img src="images/7.jfif"
                 alt="Triple Guest House">

            <div class="image-badge">

                <strong>
                    TRIPLE
                </strong>

                <small>
                    GUEST HOUSE
                </small>

            </div>

        </div>


        <div class="welcome-content">

            <span class="section-label">
                WELCOME TO TRIPLE
            </span>

            <h2 class="section-title">

                More Than A Stay.
                <span>A Feeling.</span>

            </h2>

            <p>

                Triple Guest House is a welcoming
                destination created for guests looking
                for comfort, peace and quality hospitality.

            </p>

            <p>

                Whether you are travelling for business,
                enjoying a holiday or simply taking time
                to relax, we provide an environment where
                you can rest and recharge.

            </p>


            <div class="welcome-list">

                <div>
                    <i class="fa-solid fa-check"></i>
                    Comfortable Rooms
                </div>

                <div>
                    <i class="fa-solid fa-check"></i>
                    Warm Hospitality
                </div>

                <div>
                    <i class="fa-solid fa-check"></i>
                    Sauna
                </div>

                <div>
                    <i class="fa-solid fa-check"></i>
                    Massage
                </div>

            </div>


            <a href="about.php"
               class="btn btn-green">

                Discover Our Story

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>



<!-- =====================================================
     VIDEO
===================================================== -->

<section class="section video-section">

    <div class="container video-grid">


        <div class="video-text">

            <span class="section-label">
                EXPERIENCE TRIPLE
            </span>

            <h2 class="section-title">

                See The Place
                <span>Before You Arrive.</span>

            </h2>

            <p>

                Take a glimpse into the atmosphere,
                accommodation and relaxing environment
                waiting for you at Triple Guest House.

            </p>


            <a href="https://www.youtube.com/watch?v=eP8LpLeXMbk"
               target="_blank"
               rel="noopener"
               class="btn btn-green">

                Watch On YouTube

                <i class="fa-brands fa-youtube"></i>

            </a>

        </div>


        <div class="video-box">

            <iframe
                src="https://www.youtube.com/embed/eP8LpLeXMbk"
                title="Triple Guest House"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</section>



<!-- =====================================================
     ROOMS
===================================================== -->

<section class="section"
         id="rooms">

    <div class="container">


        <div class="rooms-heading">

            <div>

                <span class="section-label">
                    ACCOMMODATION
                </span>

                <h2 class="section-title">

                    Rooms Designed
                    <span>For Comfort.</span>

                </h2>

            </div>


            <a href="booking.php"
               class="btn btn-green">

                Book A Room

            </a>

        </div>


        <div class="rooms-grid">


            <!-- ROOM 1 -->

            <div class="room-card">

                <div class="room-image">

                    <img src="images/9.jfif"
                         alt="Standard Room">

                </div>

                <div class="room-info">

                    <h3>
                        Standard Room
                    </h3>

                    <p>

                        A comfortable and welcoming
                        space for a relaxing stay.

                    </p>

                    <div class="room-bottom">

                        <span>
                            Comfortable Stay
                        </span>

                        <a href="booking.php"
                           class="room-link">

                            Book Now →

                        </a>

                    </div>

                </div>

            </div>


            <!-- ROOM 2 -->

            <div class="room-card">

                <div class="room-image">

                    <img src="images/10.jfif"
                         alt="Deluxe Room">

                </div>

                <div class="room-info">

                    <h3>
                        Deluxe Room
                    </h3>

                    <p>

                        Enjoy additional space and a
                        more refined guest experience.

                    </p>

                    <div class="room-bottom">

                        <span>
                            Premium Comfort
                        </span>

                        <a href="booking.php"
                           class="room-link">

                            Book Now →

                        </a>

                    </div>

                </div>

            </div>


            <!-- ROOM 3 -->

            <div class="room-card">

                <div class="room-image">

                    <img src="images/11.jfif"
                         alt="Luxury Room">

                </div>

                <div class="room-info">

                    <h3>
                        Luxury Room
                    </h3>

                    <p>

                        A sophisticated space created
                        for an exceptional guest experience.

                    </p>

                    <div class="room-bottom">

                        <span>
                            Luxury Experience
                        </span>

                        <a href="booking.php"
                           class="room-link">

                            Book Now →

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     WELLNESS
===================================================== -->

<section class="section wellness"
         id="wellness">

    <div class="container wellness-grid">


        <div class="wellness-images">

            <img src="images/11.jfif"
                 alt="Sauna">

            <img src="images/2.jfif"
                 alt="Massage">

        </div>


        <div class="wellness-content">

            <span class="section-label">
                WELLNESS & RELAXATION
            </span>

            <h2 class="section-title">

                Take Time To
                <span>Relax.</span>

            </h2>

            <p class="section-text">

                Your stay should be about more than
                accommodation. Take time to relax,
                refresh your body and recharge your mind.

            </p>


            <!-- SAUNA -->

            <div class="wellness-item">

                <div class="wellness-icon">

                    <i class="fa-solid fa-temperature-high"></i>

                </div>

                <div>

                    <h3>
                        Sauna
                    </h3>

                    <p>

                        Enjoy a peaceful sauna experience
                        after a busy day.

                    </p>

                </div>

            </div>


            <!-- MASSAGE -->

            <div class="wellness-item">

                <div class="wellness-icon">

                    <i class="fa-solid fa-hands"></i>

                </div>

                <div>

                    <h3>
                        Massage
                    </h3>

                    <p>

                        Relax and unwind with our
                        massage experience.

                    </p>

                </div>

            </div>


            <a href="booking.php"
               class="btn btn-green">

                Book Your Experience

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>



<!-- =====================================================
     WHY CHOOSE US
===================================================== -->

<section class="section why">

    <div class="container">


        <div class="why-heading">

            <span class="section-label">
                WHY TRIPLE
            </span>

            <h2 class="section-title">

                Stay With
                <span>Confidence.</span>

            </h2>

            <p class="section-text">

                Everything is designed around creating
                a comfortable and memorable experience.

            </p>

        </div>


        <div class="why-grid">


            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-bed"></i>

                </div>

                <h3>
                    Comfortable
                </h3>

                <p>

                    Carefully prepared spaces for
                    a peaceful stay.

                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-heart"></i>

                </div>

                <h3>
                    Hospitality
                </h3>

                <p>

                    Warm and friendly service
                    throughout your stay.

                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-spa"></i>

                </div>

                <h3>
                    Wellness
                </h3>

                <p>

                    Sauna and massage to help
                    you relax.

                </p>

            </div>


            <div class="why-card">

                <div class="why-icon">

                    <i class="fa-solid fa-shield-heart"></i>

                </div>

                <h3>
                    Peaceful
                </h3>

                <p>

                    A welcoming environment
                    where you can feel at ease.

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
            YOUR HOME AWAY FROM HOME
        </span>

        <h2>
            Your Comfortable Stay
            Starts Here.
        </h2>

        <p>

            Experience comfort, hospitality and
            relaxation at Triple Guest House.

        </p>

        <a href="booking.php"
           class="btn">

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


        <!-- BRAND -->

        <div class="footer-brand">

            <a href="index.php"
               class="footer-brand-logo">

                <img src="images/logo.jpeg"
                     alt="Triple Guest House">

            </a>

            <p>

                Comfort, hospitality and relaxation.
                Your peaceful stay starts here.

            </p>


            <div class="socials">

                <a href="#"
                   aria-label="Facebook">

                    <i class="fa-brands fa-facebook-f"></i>

                </a>

                <a href="#"
                   aria-label="Instagram">

                    <i class="fa-brands fa-instagram"></i>

                </a>

                <a href="https://wa.me/250784599080"
                   target="_blank"
                   rel="noopener"
                   aria-label="WhatsApp">

                    <i class="fa-brands fa-whatsapp"></i>

                </a>

                <a href="#"
                   aria-label="YouTube">

                    <i class="fa-brands fa-youtube"></i>

                </a>

            </div>

        </div>


        <!-- QUICK LINKS -->

        <div>

            <h3 class="footer-title">
                Quick Links
            </h3>

            <div class="footer-links">

                <a href="index.php">
                    Home
                </a>

                <a href="about.php">
                    About Us
                </a>

                <a href="gallery.php">
                    Gallery
                </a>

                <a href="contact.php">
                    Contact Us
                </a>

                <a href="booking.php">
                    Book Now
                </a>

            </div>

        </div>


        <!-- SERVICES -->

        <div>

            <h3 class="footer-title">
                Services
            </h3>

            <div class="footer-links">

                <a href="#rooms">
                    Accommodation
                </a>

                <a href="#wellness">
                    Sauna
                </a>

                <a href="#wellness">
                    Massage
                </a>

                <a href="booking.php">
                    Reservations
                </a>

            </div>

        </div>


        <!-- CONTACT -->

        <div class="footer-contact">

            <h3 class="footer-title">
                Contact
            </h3>

            <p>

                <i class="fa-solid fa-location-dot"></i>

                Rwanda

            </p>

            <p>

                <i class="fa-solid fa-phone"></i>

                +250 784 599 080

            </p>

            <p>

                <i class="fa-solid fa-envelope"></i>

                info@tripleguesthouse.com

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
   rel="noopener"
   aria-label="Chat with Triple Guest House on WhatsApp">

    <i class="fa-brands fa-whatsapp"></i>

</a>



<!-- MAIN JAVASCRIPT -->

<script src="main.js"></script>


</body>
</html>