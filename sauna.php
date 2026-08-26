
<?php

require_once "includes/db.php";

$wellnessServices = [];

$sql = "
    SELECT
        id,
        title,
        description,
        price,
        image,
        status
    FROM wellness
    ORDER BY id DESC
";

$result = $conn->query($sql);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        $wellnessServices[] = $row;

    }

}


/*
|--------------------------------------------------------------------------
| FORMAT MONEY
|--------------------------------------------------------------------------
*/

function formatRwf($amount)
{
    return number_format(
        (float)$amount,
        0,
        '.',
        ','
    ) . " RWF";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Sauna & Wellness | Triple Guest House</title>

<meta name="description"
      content="Relax and refresh at Triple Guest House with our sauna and wellness experiences.">

<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* =========================================================
   RESET
========================================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {

    font-family: "Poppins", sans-serif;

    background: #f6f9f6;

    color: #26372e;

    line-height: 1.7;
}

a {
    text-decoration: none;
}

img {
    max-width: 100%;
    display: block;
}

.container {

    width: min(1200px, 90%);

    margin: auto;
}


/* =========================================================
   NAVBAR
========================================================= */

.navbar {

    background: #123c2a;

    padding: 18px 0;

    box-shadow:
        0 5px 25px rgba(0,0,0,.12);

    position: relative;

    z-index: 1000;
}

.nav-container {

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.logo img {

    width: 150px;

    max-height: 55px;

    object-fit: contain;
}

.nav-links {

    display: flex;

    align-items: center;

    gap: 35px;
}

.nav-links a {

    color: #fff;

    font-size: 12px;

    transition: .3s;
}

.nav-links a:hover,
.nav-links a.active {

    color: #bde3cc;
}

.nav-book {

    background: #fff;

    color: #123c2a !important;

    padding: 12px 20px;

    font-size: 10px !important;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1px;
}

.menu-btn {

    display: none;

    border: 0;

    background: transparent;

    color: #fff;

    font-size: 22px;

    cursor: pointer;
}


/* =========================================================
   HERO
========================================================= */

.sauna-hero {

    min-height: 500px;

    background:

        linear-gradient(
            rgba(8,40,27,.87),
            rgba(8,40,27,.60)
        ),

        url("images/a.webp")
        center/cover;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    color: #fff;
}

.hero-content {

    padding: 60px 0;

    max-width: 800px;

    margin: auto;
}

.hero-label {

    color: #bde3cc;

    font-size: 10px;

    letter-spacing: 4px;

    font-weight: 600;

    margin-bottom: 15px;
}

.sauna-hero h1 {

    font-family: "Playfair Display", serif;

    font-size: clamp(48px, 7vw, 75px);

    line-height: 1.1;

    margin-bottom: 18px;
}

.sauna-hero p {

    max-width: 680px;

    margin: auto;

    color: #dce8e1;

    font-size: 13px;

    line-height: 1.9;
}


/* =========================================================
   INTRO
========================================================= */

.intro {

    padding: 90px 0 60px;

    text-align: center;
}

.intro-label {

    color: #2f8055;

    font-size: 9px;

    letter-spacing: 4px;

    font-weight: 600;
}

.intro h2 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: clamp(34px, 5vw, 50px);

    margin: 10px 0 18px;
}

.intro p {

    max-width: 720px;

    margin: auto;

    color: #718078;

    font-size: 12px;

    line-height: 1.9;
}


/* =========================================================
   WELLNESS SERVICES
========================================================= */

.wellness-section {

    padding: 30px 0 100px;
}

.section-heading {

    text-align: center;

    margin-bottom: 50px;
}

.section-heading span {

    color: #2f8055;

    font-size: 9px;

    letter-spacing: 4px;

    font-weight: 600;
}

.section-heading h2 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: clamp(34px, 5vw, 50px);

    margin-top: 10px;
}

.section-heading p {

    max-width: 650px;

    margin: 12px auto 0;

    color: #718078;

    font-size: 11px;
}


/* =========================================================
   WELLNESS CARD
========================================================= */

.wellness-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 35px;
}

.wellness-card {

    background: #fff;

    border: 1px solid #e3ebe5;

    overflow: hidden;

    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.wellness-card:hover {

    transform: translateY(-5px);

    box-shadow:
        0 18px 45px rgba(18,60,42,.10);
}

.wellness-image {

    height: 340px;

    position: relative;

    overflow: hidden;

    background: #edf3ef;
}

.wellness-image img {

    width: 100%;

    height: 100%;

    object-fit: cover;

    transition: transform .5s ease;
}

.wellness-card:hover
.wellness-image img {

    transform: scale(1.04);
}


/* STATUS */

.status-badge {

    position: absolute;

    top: 18px;

    right: 18px;

    padding: 7px 12px;

    font-size: 8px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1px;

    background: #fff;

    color: #2f8055;

    box-shadow:
        0 5px 20px rgba(0,0,0,.12);
}

.status-badge.unavailable {

    color: #b44d4d;

    background: #fff;
}


/* CARD CONTENT */

.wellness-content {

    padding: 28px 30px 30px;
}

.wellness-label {

    color: #2f8055;

    font-size: 8px;

    letter-spacing: 3px;

    font-weight: 600;

    text-transform: uppercase;

    margin-bottom: 7px;
}

.wellness-content h3 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 28px;

    margin-bottom: 10px;
}

.wellness-description {

    color: #718078;

    font-size: 11px;

    line-height: 1.9;

    min-height: 63px;

    margin-bottom: 22px;
}

.wellness-bottom {

    border-top: 1px solid #e8eee9;

    padding-top: 18px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;
}

.wellness-price small {

    display: block;

    color: #8a968f;

    font-size: 8px;

    text-transform: uppercase;

    letter-spacing: 1px;
}

.wellness-price strong {

    display: block;

    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 21px;

    margin-top: 2px;
}

.wellness-book {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    background: #123c2a;

    color: #fff;

    padding: 12px 17px;

    font-size: 9px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1px;

    transition: .3s;
}

.wellness-book:hover {

    background: #2f8055;
}

.wellness-book.disabled {

    background: #c9d1cc;

    color: #fff;

    cursor: not-allowed;

    pointer-events: none;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-state {

    grid-column: 1 / -1;

    background: #fff;

    border: 1px solid #e3ebe5;

    padding: 70px 30px;

    text-align: center;
}

.empty-icon {

    width: 70px;

    height: 70px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #edf6f0;

    color: #2f8055;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;
}

.empty-state h3 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 28px;

    margin-bottom: 8px;
}

.empty-state p {

    color: #718078;

    font-size: 11px;
}


/* =========================================================
   BENEFITS
========================================================= */

.benefits {

    background: #123c2a;

    padding: 90px 0;

    color: #fff;
}

.benefits-heading {

    text-align: center;

    margin-bottom: 55px;
}

.benefits-heading span {

    color: #bde3cc;

    font-size: 9px;

    letter-spacing: 4px;
}

.benefits-heading h2 {

    font-family: "Playfair Display", serif;

    font-size: 42px;

    margin-top: 10px;
}

.benefits-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 30px;
}

.benefit {

    text-align: center;

    padding: 35px 25px;

    border:
        1px solid rgba(255,255,255,.12);
}

.benefit-icon {

    width: 60px;

    height: 60px;

    margin: 0 auto 20px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        rgba(255,255,255,.08);

    color: #bde3cc;

    font-size: 21px;
}

.benefit h3 {

    font-family: "Playfair Display", serif;

    font-size: 22px;

    margin-bottom: 10px;
}

.benefit p {

    color: #b7c9be;

    font-size: 10px;

    line-height: 1.8;
}


/* =========================================================
   CTA
========================================================= */

.cta {

    padding: 90px 0;

    text-align: center;

    background: #f6f9f6;
}

.cta h2 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 42px;

    margin-bottom: 15px;
}

.cta p {

    color: #718078;

    font-size: 11px;

    margin-bottom: 25px;
}

.book-btn {

    display: inline-flex;

    align-items: center;

    gap: 10px;

    background: #123c2a;

    color: #fff;

    padding: 15px 25px;

    font-size: 10px;

    font-weight: 600;

    letter-spacing: 1px;

    text-transform: uppercase;

    transition: .3s;
}

.book-btn:hover {

    background: #2f8055;
}


/* =========================================================
   FOOTER
========================================================= */

.footer {

    background: #08281b;

    color: #fff;

    padding: 65px 0 25px;
}

.footer-grid {

    display: grid;

    grid-template-columns:
        1.4fr 1fr 1fr 1fr;

    gap: 45px;

    padding-bottom: 45px;

    border-bottom:
        1px solid rgba(255,255,255,.12);
}

.footer-logo img {

    width: 145px;

    margin-bottom: 18px;
}

.footer-about {

    color: #9db1a5;

    font-size: 10px;

    line-height: 1.9;

    max-width: 280px;
}

.footer h4 {

    font-family: "Playfair Display", serif;

    font-size: 18px;

    margin-bottom: 18px;
}

.footer-links {

    display: flex;

    flex-direction: column;

    gap: 10px;
}

.footer-links a {

    color: #9db1a5;

    font-size: 10px;

    transition: .3s;
}

.footer-links a:hover {

    color: #bde3cc;
}

.social-links {

    display: flex;

    gap: 10px;

    margin-top: 18px;
}

.social-links a {

    width: 35px;

    height: 35px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid rgba(255,255,255,.2);

    color: #fff;

    transition: .3s;
}

.social-links a:hover {

    background: #2f8055;

    border-color: #2f8055;
}

.footer-bottom {

    display: flex;

    justify-content: space-between;

    padding-top: 22px;

    color: #74887c;

    font-size: 9px;
}


/* =========================================================
   WHATSAPP
========================================================= */

.whatsapp {

    position: fixed;

    right: 25px;

    bottom: 25px;

    width: 55px;

    height: 55px;

    border-radius: 50%;

    background: #25D366;

    color: #fff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;

    z-index: 999;

    box-shadow:
        0 8px 25px rgba(0,0,0,.2);
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:900px) {

    .wellness-grid {

        grid-template-columns: 1fr;
    }

    .benefits-grid {

        grid-template-columns: 1fr;
    }

    .footer-grid {

        grid-template-columns: 1fr 1fr;
    }
}


@media(max-width:700px) {

    .nav-links {

        display: none;

        position: absolute;

        top: 100%;

        left: 0;

        right: 0;

        background: #123c2a;

        padding: 25px;

        flex-direction: column;

        gap: 20px;

        box-shadow:
            0 10px 25px rgba(0,0,0,.15);
    }

    .nav-links.mobile-open {

        display: flex;
    }

    .nav-book {

        display: none;
    }

    .menu-btn {

        display: block;
    }

    .wellness-image {

        height: 280px;
    }

    .wellness-bottom {

        align-items: flex-start;

        flex-direction: column;
    }

    .wellness-book {

        width: 100%;

        justify-content: center;
    }

    .footer-grid {

        grid-template-columns: 1fr;
    }

    .footer-bottom {

        flex-direction: column;

        gap: 10px;

        text-align: center;
    }

}


/* =========================================================
   SMALL PHONES
========================================================= */

@media(max-width:450px) {

    .sauna-hero {

        min-height: 430px;
    }

    .sauna-hero h1 {

        font-size: 43px;
    }

    .intro,
    .cta {

        padding: 65px 0;
    }

    .wellness-content {

        padding: 23px;
    }

    .wellness-content h3 {

        font-size: 25px;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<?php require_once "includes/navbar.php"; ?>


<!-- =====================================================
     HERO
===================================================== -->

<section class="sauna-hero">

    <div class="container">

        <div class="hero-content">

            <div class="hero-label">
                TRIPLE GUEST HOUSE
            </div>

            <h1>
                Sauna & Wellness
            </h1>

            <p>
                Take a moment to slow down, relax and
                enjoy a peaceful wellness experience
                during your stay.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     INTRO
===================================================== -->

<section class="intro">

    <div class="container">

        <div class="intro-label">
            RELAX • REFRESH • RECHARGE
        </div>

        <h2>
            Your Time To Unwind
        </h2>

        <p>
            Discover our wellness experiences designed
            to help you relax, refresh and make your
            stay at Triple Guest House even more special.
        </p>

    </div>

</section>


<!-- =====================================================
     WELLNESS SERVICES
===================================================== -->

<section class="wellness-section">

    <div class="container">


        <div class="section-heading">

            <span>
                OUR WELLNESS EXPERIENCES
            </span>

            <h2>
                Relax Your Way
            </h2>

            <p>
                Choose from the wellness experiences
                currently available at Triple Guest House.
            </p>

        </div>


        <div class="wellness-grid">


<?php if (count($wellnessServices) > 0): ?>


<?php foreach ($wellnessServices as $service): ?>


<?php

    $serviceId =
        (int)$service['id'];

    $serviceTitle =
        trim($service['title'] ?? '');

    $serviceDescription =
        trim($service['description'] ?? '');

    $servicePrice =
        (float)($service['price'] ?? 0);

    $serviceImage =
        trim($service['image'] ?? '');

    $serviceStatus =
        strtolower(
            trim(
                $service['status'] ?? 'available'
            )
        );


    /*
    |--------------------------------------------------------------------------
    | IMAGE PATH
    |--------------------------------------------------------------------------
    */

    if ($serviceImage !== '') {

        $imagePath =
            "images/wellness/" .
            $serviceImage;

    } else {

        $imagePath =
            "images/sauna.webp";
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    $isAvailable =
        $serviceStatus === 'available';

?>


<article class="wellness-card">


    <!-- IMAGE -->

    <div class="wellness-image">

        <img
            src="<?= htmlspecialchars($imagePath) ?>"
            alt="<?= htmlspecialchars($serviceTitle) ?>"
            loading="lazy"
            onerror="this.src='images/sauna.webp';"
        >


        <?php if ($isAvailable): ?>

            <div class="status-badge">

                <i class="fa-solid fa-circle-check"></i>

                Available

            </div>

        <?php else: ?>

            <div class="status-badge unavailable">

                <i class="fa-solid fa-circle-xmark"></i>

                Unavailable

            </div>

        <?php endif; ?>


    </div>


    <!-- CONTENT -->

    <div class="wellness-content">


        <div class="wellness-label">

            Wellness Experience

        </div>


        <h3>

            <?= htmlspecialchars(
                $serviceTitle
            ) ?>

        </h3>


        <p class="wellness-description">

            <?= htmlspecialchars(
                $serviceDescription !== ''
                    ? $serviceDescription
                    : 'Enjoy a relaxing wellness experience at Triple Guest House.'
            ) ?>

        </p>


        <div class="wellness-bottom">


            <div class="wellness-price">

                <small>
                    Price
                </small>

                <strong>

                    <?= formatRwf(
                        $servicePrice
                    ) ?>

                </strong>

            </div>


            <?php if ($isAvailable): ?>

                <a
                    href="booking.php?wellness=<?= $serviceId ?>"
                    class="wellness-book"
                >

                    Book Experience

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            <?php else: ?>

                <span class="wellness-book disabled">

                    Currently Unavailable

                </span>

            <?php endif; ?>


        </div>


    </div>


</article>


<?php endforeach; ?>


<?php else: ?>


<!-- EMPTY -->

<div class="empty-state">

    <div class="empty-icon">

        <i class="fa-solid fa-spa"></i>

    </div>

    <h3>
        Wellness Experiences Coming Soon
    </h3>

    <p>
        Our wellness experiences are currently
        being prepared. Please check back soon.
    </p>

</div>


<?php endif; ?>


        </div>

    </div>

</section>


<!-- =====================================================
     BENEFITS
===================================================== -->

<section class="benefits">

    <div class="container">


        <div class="benefits-heading">

            <span>
                THE EXPERIENCE
            </span>

            <h2>
                Wellness At Your Stay
            </h2>

        </div>


        <div class="benefits-grid">


            <div class="benefit">

                <div class="benefit-icon">

                    <i class="fa-solid fa-spa"></i>

                </div>

                <h3>
                    Relaxation
                </h3>

                <p>
                    Give yourself time away from
                    the everyday routine in a calm
                    and comfortable environment.
                </p>

            </div>


            <div class="benefit">

                <div class="benefit-icon">

                    <i class="fa-solid fa-heart-pulse"></i>

                </div>

                <h3>
                    Refresh
                </h3>

                <p>
                    Enjoy wellness experiences
                    designed to help you slow down
                    and feel refreshed.
                </p>

            </div>


            <div class="benefit">

                <div class="benefit-icon">

                    <i class="fa-solid fa-star"></i>

                </div>

                <h3>
                    Complete Your Stay
                </h3>

                <p>
                    Combine comfortable accommodation
                    with a peaceful wellness experience.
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

        <h2>
            Ready To Relax?
        </h2>

        <p>
            Book your stay and enjoy the wellness
            experiences available at Triple Guest House.
        </p>

        <a
            href="booking.php"
            class="book-btn"
        >

            Book Your Stay

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="container">

        <div class="footer-grid">


            <!-- BRAND -->

            <div>

                <a
                    href="index.php"
                    class="footer-logo"
                >

                    <img
                        src="images/logo.jpeg"
                        alt="Triple Guest House"
                    >

                </a>


                <p class="footer-about">

                    Triple Guest House offers comfortable
                    accommodation and relaxing wellness
                    experiences in a welcoming environment.

                </p>


                <div class="social-links">

                    <a href="#"
                       aria-label="Facebook">

                        <i class="fa-brands fa-facebook-f"></i>

                    </a>

                    <a href="#"
                       aria-label="Instagram">

                        <i class="fa-brands fa-instagram"></i>

                    </a>

                    <a href="#"
                       aria-label="TikTok">

                        <i class="fa-brands fa-tiktok"></i>

                    </a>

                    <a
                        href="https://wa.me/250784599080"
                        target="_blank"
                        aria-label="WhatsApp"
                    >

                        <i class="fa-brands fa-whatsapp"></i>

                    </a>

                </div>

            </div>


            <!-- QUICK LINKS -->

            <div>

                <h4>
                    Quick Links
                </h4>

                <div class="footer-links">

                    <a href="index.php">
                        Home
                    </a>

                    <a href="about.php">
                        About Us
                    </a>

                    <a href="rooms.php">
                        Rooms
                    </a>

                    <a href="sauna.php">
                        Sauna & Wellness
                    </a>

                    <a href="gallery.php">
                        Gallery
                    </a>

                </div>

            </div>


            <!-- RESERVATIONS -->

            <div>

                <h4>
                    Reservations
                </h4>

                <div class="footer-links">

                    <a href="booking.php">
                        Book Your Stay
                    </a>

                    <a href="contact.php">
                        Contact Us
                    </a>

                </div>

            </div>


            <!-- CONTACT -->

            <div>

                <h4>
                    Contact
                </h4>

                <div class="footer-links">

                    <a href="tel:+250784599080">

                        <i class="fa-solid fa-phone"></i>

                        +250 784 599 080

                    </a>


                    <a href="mailto:info@tripleguesthouse.com">

                        <i class="fa-solid fa-envelope"></i>

                        Email Us

                    </a>

                </div>

            </div>


        </div>


        <div class="footer-bottom">

            <span>

                © <?= date("Y") ?>
                Triple Guest House.
                All Rights Reserved.

            </span>

            <span>

                Hospitality • Comfort • Wellness

            </span>

        </div>

    </div>

</footer>


<!-- =====================================================
     WHATSAPP
===================================================== -->

<a
    href="https://wa.me/250784599080"
    target="_blank"
    class="whatsapp"
    aria-label="Chat on WhatsApp"
>

    <i class="fa-brands fa-whatsapp"></i>

</a>


<!-- =====================================================
     MOBILE MENU
===================================================== -->

<script>

const menuBtn =
    document.querySelector(".menu-btn");

const navLinks =
    document.querySelector(".nav-links");


if (menuBtn && navLinks) {

    menuBtn.addEventListener(
        "click",
        function () {

            navLinks.classList.toggle(
                "mobile-open"
            );

        }
    );

}

</script>


</body>

</html>
```
