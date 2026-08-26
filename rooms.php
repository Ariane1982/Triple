<?php

require_once "includes/db.php";

/* =====================================================
   GET AVAILABLE ROOMS
===================================================== */

$sql = "
    SELECT
        id,
        room_name,
        description,
        price,
        image,
        status
    FROM rooms
    ORDER BY id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Our Rooms | Triple Guest House</title>

    <meta
        name="description"
        content="Discover comfortable rooms and accommodation at Triple Guest House."
    >

    <!-- GOOGLE FONTS -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


<style>

/* =====================================================
   RESET
===================================================== */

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


/* =====================================================
   NAVBAR
===================================================== */

.navbar {
    background: #123c2a;
    padding: 18px 0;
    box-shadow: 0 5px 25px rgba(0,0,0,.12);
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    display: flex;
    align-items: center;
    height: 60px;
}

.logo img {
    width: 150px;
    height: auto;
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
    color: #123c2a;
    padding: 12px 20px;
    font-size: 10px;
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


/* =====================================================
   HERO
===================================================== */

.rooms-hero {

    min-height: 450px;

    background:
        linear-gradient(
            rgba(8,40,27,.87),
            rgba(8,40,27,.62)
        ),
        url("images/a.webp")
        center/cover;

    display: flex;
    align-items: center;
    justify-content: center;

    text-align: center;

    color: #fff;
}

.rooms-hero-content {
    padding: 60px 0;
}

.hero-label {
    color: #bde3cc;
    font-size: 10px;
    letter-spacing: 4px;
    font-weight: 600;
    margin-bottom: 15px;
}

.rooms-hero h1 {
    font-family: "Playfair Display", serif;
    font-size: clamp(48px, 7vw, 72px);
    margin-bottom: 18px;
}

.rooms-hero p {
    max-width: 680px;
    margin: auto;
    color: #dce8e1;
    font-size: 13px;
    line-height: 1.9;
}


/* =====================================================
   INTRO
===================================================== */

.rooms-intro {
    padding: 85px 0 45px;
    text-align: center;
}

.intro-label {
    color: #2f8055;
    font-size: 9px;
    letter-spacing: 4px;
    font-weight: 600;
}

.rooms-intro h2 {
    font-family: "Playfair Display", serif;
    color: #123c2a;
    font-size: clamp(32px, 5vw, 48px);
    margin: 10px 0 15px;
}

.rooms-intro p {
    max-width: 680px;
    margin: auto;
    color: #718078;
    font-size: 12px;
    line-height: 1.9;
}


/* =====================================================
   ROOMS
===================================================== */

.rooms-section {
    padding: 30px 0 100px;
}

.rooms-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 28px;
}


/* =====================================================
   ROOM CARD
===================================================== */

.room-card {

    background: #fff;

    box-shadow:
        0 15px 45px rgba(12,44,30,.08);

    overflow: hidden;

    transition:
        transform .35s ease,
        box-shadow .35s ease;
}

.room-card:hover {

    transform: translateY(-7px);

    box-shadow:
        0 20px 55px rgba(12,44,30,.14);
}


/* =====================================================
   IMAGE
===================================================== */

.room-image-wrap {

    position: relative;

    height: 270px;

    overflow: hidden;

    background: #eaf1ec;
}

.room-image {

    width: 100%;
    height: 100%;

    object-fit: cover;

    transition:
        transform .5s ease;
}

.room-card:hover .room-image {

    transform: scale(1.05);
}


/* =====================================================
   STATUS
===================================================== */

.room-status {

    position: absolute;

    top: 18px;
    left: 18px;

    padding: 8px 12px;

    font-size: 8px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1px;
}

.room-status.available {

    background: #eaf5ee;

    color: #2f8055;
}

.room-status.unavailable {

    background: #fff0f0;

    color: #a52828;
}


/* =====================================================
   CARD CONTENT
===================================================== */

.room-content {

    padding: 28px;
}

.room-content h3 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 27px;

    margin-bottom: 10px;
}

.room-description {

    color: #78867f;

    font-size: 10px;

    line-height: 1.8;

    min-height: 55px;

    margin-bottom: 22px;
}


/* =====================================================
   CARD BOTTOM
===================================================== */

.room-bottom {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;

    padding-top: 20px;

    border-top:
        1px solid #e5ece7;
}

.room-price {

    color: #2f8055;

    font-weight: 600;

    font-size: 17px;
}

.room-price small {

    color: #8b968f;

    font-size: 8px;

    font-weight: 400;
}


/* =====================================================
   BOOK BUTTON
===================================================== */

.room-button {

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

.room-button:hover {

    background: #2f8055;
}

.room-button.disabled {

    background: #d9e0db;

    color: #78867f;

    pointer-events: none;
}


/* =====================================================
   EMPTY STATE
===================================================== */

.no-rooms {

    grid-column: 1 / -1;

    text-align: center;

    padding: 70px 20px;

    background: #fff;

    box-shadow:
        0 15px 45px rgba(12,44,30,.06);
}

.no-rooms i {

    font-size: 40px;

    color: #2f8055;

    margin-bottom: 20px;
}

.no-rooms h3 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 28px;

    margin-bottom: 10px;
}

.no-rooms p {

    color: #78867f;

    font-size: 11px;
}


/* =====================================================
   EXPERIENCE SECTION
===================================================== */

.experience {

    padding: 80px 0;

    background: #123c2a;

    color: #fff;
}

.experience-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 35px;
}

.experience-item {

    text-align: center;

    padding: 20px;
}

.experience-icon {

    width: 55px;
    height: 55px;

    margin: 0 auto 18px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: rgba(255,255,255,.1);

    color: #bde3cc;

    font-size: 19px;
}

.experience-item h4 {

    font-family: "Playfair Display", serif;

    font-size: 20px;

    margin-bottom: 8px;
}

.experience-item p {

    color: #b7c9be;

    font-size: 10px;

    line-height: 1.8;
}


/* =====================================================
   FOOTER
===================================================== */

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


/* =====================================================
   SOCIAL MEDIA
===================================================== */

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

    border: 1px solid rgba(255,255,255,.2);

    color: #fff;

    font-size: 13px;

    transition: .3s;
}

.social-links a:hover {

    background: #2f8055;

    border-color: #2f8055;

    transform: translateY(-3px);
}


/* =====================================================
   FOOTER BOTTOM
===================================================== */

.footer-bottom {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding-top: 22px;

    color: #74887c;

    font-size: 9px;
}


/* =====================================================
   WHATSAPP
===================================================== */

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


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width: 1000px) {

    .rooms-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

    .footer-grid {

        grid-template-columns:
            repeat(2, 1fr);
    }

}


@media(max-width: 700px) {

    .nav-links,
    .nav-book {

        display: none;
    }

    .menu-btn {

        display: block;
    }

    .rooms-grid {

        grid-template-columns: 1fr;
    }

    .experience-grid {

        grid-template-columns: 1fr;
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

</style>

</head>


<body>

<?php require_once "includes/navbar.php"; ?>

<!-- =====================================================
     HERO
===================================================== -->

<section class="rooms-hero">

    <div class="rooms-hero-content">

        <div class="hero-label">
            TRIPLE GUEST HOUSE
        </div>

        <h1>
            Our Rooms
        </h1>

        <p>
            Discover comfortable and thoughtfully
            prepared rooms designed to give you a
            peaceful and memorable stay.
        </p>

    </div>

</section>



<!-- =====================================================
     INTRO
===================================================== -->

<section class="rooms-intro">

    <div class="container">

        <div class="intro-label">
            ACCOMMODATION
        </div>

        <h2>
            A Room Made For Your Stay
        </h2>

        <p>
            Whether you are visiting for business,
            relaxation or a special occasion, choose
            the room that best fits your needs.
        </p>

    </div>

</section>



<!-- =====================================================
     ROOMS
===================================================== -->

<section class="rooms-section">

    <div class="container">

        <div class="rooms-grid">


            <?php if ($result->num_rows > 0): ?>


                <?php while ($room = $result->fetch_assoc()): ?>


                    <article class="room-card">


                        <!-- IMAGE -->

                        <div class="room-image-wrap">


                            <?php if (!empty($room["image"])): ?>

                                <img
                                    src="images/rooms/<?= htmlspecialchars($room["image"]) ?>"
                                    alt="<?= htmlspecialchars($room["room_name"]) ?>"
                                    class="room-image"
                                >

                            <?php else: ?>

                                <img
                                    src="images/a.webp"
                                    alt="Triple Guest House"
                                    class="room-image"
                                >

                            <?php endif; ?>


                            <!-- STATUS -->

                            <?php if ($room["status"] === "available"): ?>

                                <span class="room-status available">
                                    Available
                                </span>

                            <?php else: ?>

                                <span class="room-status unavailable">
                                    Unavailable
                                </span>

                            <?php endif; ?>


                        </div>


                        <!-- CONTENT -->

                        <div class="room-content">


                            <h3>
                                <?= htmlspecialchars($room["room_name"]) ?>
                            </h3>


                            <p class="room-description">

                                <?= htmlspecialchars(
                                    $room["description"] ?: "A comfortable room prepared for a relaxing stay."
                                ) ?>

                            </p>


                            <div class="room-bottom">


                                <div class="room-price">

                                    <?= number_format(
                                        (float) $room["price"]
                                    ) ?>

                                    RWF

                                    <small>
                                        / night
                                    </small>

                                </div>


                                <?php if ($room["status"] === "available"): ?>

                                    <a
                                        href="booking.php?room=<?= (int) $room["id"] ?>"
                                        class="room-button"
                                    >

                                        Book Now

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                <?php else: ?>

                                    <span class="room-button disabled">

                                        Unavailable

                                    </span>

                                <?php endif; ?>


                            </div>


                        </div>

                    </article>


                <?php endwhile; ?>


            <?php else: ?>


                <div class="no-rooms">

                    <i class="fa-solid fa-bed"></i>

                    <h3>
                        No Rooms Available
                    </h3>

                    <p>
                        Our rooms are currently being
                        updated. Please check again soon.
                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>

</section>



<!-- =====================================================
     EXPERIENCE
===================================================== -->

<section class="experience">

    <div class="container">

        <div class="experience-grid">


            <div class="experience-item">

                <div class="experience-icon">

                    <i class="fa-solid fa-bed"></i>

                </div>

                <h4>
                    Comfortable Rooms
                </h4>

                <p>
                    Carefully prepared spaces designed
                    for rest and relaxation.
                </p>

            </div>


            <div class="experience-item">

                <div class="experience-icon">

                    <i class="fa-solid fa-wifi"></i>

                </div>

                <h4>
                    Modern Comfort
                </h4>

                <p>
                    Enjoy the essential comforts you need
                    throughout your stay.
                </p>

            </div>


            <div class="experience-item">

                <div class="experience-icon">

                    <i class="fa-solid fa-spa"></i>

                </div>

                <h4>
                    Wellness
                </h4>

                <p>
                    Complement your stay with our relaxing
                    wellness experiences.
                </p>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

    <div class="container">

        <div class="footer-grid">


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

                    <a
                        href="#"
                        aria-label="Facebook"
                    >
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>

                    <a
                        href="#"
                        aria-label="Instagram"
                    >
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <a
                        href="#"
                        aria-label="TikTok"
                    >
                        <i class="fa-brands fa-tiktok"></i>
                    </a>

                    <a
                        href="#"
                        aria-label="WhatsApp"
                    >
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>

                </div>

            </div>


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
                        Sauna
                    </a>

                    <a href="gallery.php">
                        Gallery
                    </a>

                </div>

            </div>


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

                    <a href="contact.php">
                        Get Directions
                    </a>

                </div>

            </div>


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
                © <?= date("Y") ?> Triple Guest House.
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
    class="whatsapp"
    target="_blank"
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


menuBtn.addEventListener("click", function() {

    if (navLinks.style.display === "flex") {

        navLinks.style.display = "none";

    } else {

        navLinks.style.display = "flex";

        navLinks.style.position = "absolute";

        navLinks.style.top = "96px";

        navLinks.style.left = "0";

        navLinks.style.right = "0";

        navLinks.style.background = "#123c2a";

        navLinks.style.padding = "25px";

        navLinks.style.flexDirection = "column";

        navLinks.style.gap = "20px";

        navLinks.style.zIndex = "1000";

    }

});

</script>


</body>

</html>