
<?php



require_once "includes/db.php";


/*
|--------------------------------------------------------------------------
| PAGE TITLE
|--------------------------------------------------------------------------
*/

$page_title = "Contact Us | Triple Guest House";


/*
|--------------------------------------------------------------------------
| CONTACT FORM PROCESSING
|--------------------------------------------------------------------------
*/

$successMessage = "";
$errorMessage = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /*
    |--------------------------------------------------------------------------
    | GET FORM DATA
    |--------------------------------------------------------------------------
    */

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        $name === "" ||
        $phone === "" ||
        $email === "" ||
        $subject === "" ||
        $message === ""
    ) {

        $errorMessage = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errorMessage = "Please enter a valid email address.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | INSERT MESSAGE
        |--------------------------------------------------------------------------
        |
        | Database table:
        | contact_messages
        |
        | Columns:
        | id
        | name
        | phone
        | email
        | subject
        | message
        | status
        | created_at
        |
        */

        $stmt = $conn->prepare("
            INSERT INTO contact_messages
            (
                name,
                phone,
                email,
                subject,
                message,
                status
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                ?,
                'unread'
            )
        ");


        if ($stmt) {

            $stmt->bind_param(
                "sssss",
                $name,
                $phone,
                $email,
                $subject,
                $message
            );


            if ($stmt->execute()) {

                $successMessage =
                    "Thank you, " .
                    htmlspecialchars($name) .
                    ". Your message has been sent successfully. Our team will get back to you shortly.";


                /*
                |--------------------------------------------------------------------------
                | CLEAR FORM VALUES
                |--------------------------------------------------------------------------
                */

                $name = "";
                $phone = "";
                $email = "";
                $subject = "";
                $message = "";

            } else {

                $errorMessage =
                    "We could not send your message. Please try again.";

            }


            $stmt->close();

        } else {

            $errorMessage =
                "Unable to process your message at the moment.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= $page_title ?></title>

    <meta name="description"
          content="Contact Triple Guest House for reservations, accommodation, sauna, massage and enquiries.">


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


    <!-- CONTACT CSS -->

    <link rel="stylesheet"
          href="css/contact.css">

</head>


<body>


<?php require_once "includes/navbar.php"; ?>


<!-- =====================================================
     HERO
===================================================== -->

<section class="page-hero">

    <div class="hero-content">

        <div class="hero-label">
            WE WOULD LOVE TO HEAR FROM YOU
        </div>

        <h1>
            Contact Us
        </h1>

        <p>
            Whether you are planning a relaxing stay,
            looking for a wellness experience or simply
            have a question, our team is ready to help.
        </p>

        <div class="breadcrumb">

            <a href="index.php">
                Home
            </a>

            <span>/</span>

            Contact Us

        </div>

    </div>

</section>



<!-- =====================================================
     CONTACT SECTION
===================================================== -->

<section class="contact-section">

    <div class="container">


        <div class="section-heading">

            <span class="section-label">
                GET IN TOUCH
            </span>

            <h2>
                Let Us Make Your
                <span>Stay Special.</span>
            </h2>

            <p>
                Reach out to Triple Guest House for
                reservations, questions, directions or
                information about our sauna and massage
                services.
            </p>

        </div>



        <div class="contact-grid">


            <!-- =================================================
                 CONTACT INFORMATION
            ================================================== -->

            <div class="contact-info">

                <h3>
                    We'd Love To Hear From You
                </h3>

                <p>
                    Our team is available to assist you
                    with reservations and any information
                    you need before your visit.
                </p>


                <div class="info-list">


                    <div class="info-item">

                        <div class="info-icon">

                            <i class="fa-solid fa-location-dot"></i>

                        </div>

                        <div class="info-text">

                            <small>
                                Our Location
                            </small>

                            <strong>
                                Rwanda
                            </strong>

                        </div>

                    </div>



                    <div class="info-item">

                        <div class="info-icon">

                            <i class="fa-solid fa-phone"></i>

                        </div>

                        <div class="info-text">

                            <small>
                                Call Us
                            </small>

                            <a href="tel:+250784599080">
                                +250 784 599 080
                            </a>

                        </div>

                    </div>



                    <div class="info-item">

                        <div class="info-icon">

                            <i class="fa-brands fa-whatsapp"></i>

                        </div>

                        <div class="info-text">

                            <small>
                                WhatsApp
                            </small>

                            <a href="https://wa.me/250784599080"
                               target="_blank"
                               rel="noopener noreferrer">

                                Chat With Us

                            </a>

                        </div>

                    </div>



                    <div class="info-item">

                        <div class="info-icon">

                            <i class="fa-solid fa-envelope"></i>

                        </div>

                        <div class="info-text">

                            <small>
                                Email
                            </small>

                            <a href="mailto:info@tripleguesthouse.com">

                                info@tripleguesthouse.com

                            </a>

                        </div>

                    </div>


                </div>



                <!-- OPENING HOURS -->

                <div class="opening-hours">

                    <h4>
                        Opening Hours
                    </h4>


                    <div class="hour-row">

                        <span>
                            Monday - Friday
                        </span>

                        <span>
                            24 Hours
                        </span>

                    </div>


                    <div class="hour-row">

                        <span>
                            Saturday
                        </span>

                        <span>
                            24 Hours
                        </span>

                    </div>


                    <div class="hour-row">

                        <span>
                            Sunday
                        </span>

                        <span>
                            24 Hours
                        </span>

                    </div>

                </div>



                <!-- SOCIAL MEDIA -->

                <div class="contact-socials">

                    <p>
                        Follow Triple Guest House
                    </p>

                    <div class="social-links">

                        <a href="https://www.facebook.com/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook">

                            <i class="fa-brands fa-facebook-f"></i>

                        </a>


                        <a href="https://www.instagram.com/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram">

                            <i class="fa-brands fa-instagram"></i>

                        </a>


                        <a href="https://wa.me/250784599080"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="WhatsApp">

                            <i class="fa-brands fa-whatsapp"></i>

                        </a>


                        <a href="https://www.tiktok.com/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok">

                            <i class="fa-brands fa-tiktok"></i>

                        </a>


                        <a href="https://www.youtube.com/"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="YouTube">

                            <i class="fa-brands fa-youtube"></i>

                        </a>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 CONTACT FORM
            ================================================== -->

            <div class="contact-form-wrapper">

                <h3>
                    Send Us A Message
                </h3>

                <p>
                    Complete the form below and our team
                    will get back to you shortly.
                </p>


                <?php if ($successMessage !== ""): ?>

                    <div class="form-alert success">

                        <i class="fa-solid fa-circle-check"></i>

                        <?= $successMessage ?>

                    </div>

                <?php endif; ?>


                <?php if ($errorMessage !== ""): ?>

                    <div class="form-alert error">

                        <i class="fa-solid fa-circle-exclamation"></i>

                        <?= htmlspecialchars($errorMessage) ?>

                    </div>

                <?php endif; ?>



                <form
                    id="contactForm"
                    method="POST"
                    action="contact.php">


                    <div class="form-row">


                        <div class="form-group">

                            <label>
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                placeholder="Your full name"
                                value="<?= htmlspecialchars($name ?? '') ?>"
                                required
                            >

                        </div>



                        <div class="form-group">

                            <label>
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                placeholder="+250784599080"
                                value="<?= htmlspecialchars($phone ?? '') ?>"
                                required
                            >

                        </div>


                    </div>



                    <div class="form-row">


                        <div class="form-group">

                            <label>
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="your@email.com"
                                value="<?= htmlspecialchars($email ?? '') ?>"
                                required
                            >

                        </div>



                        <div class="form-group">

                            <label>
                                Subject
                            </label>

                            <select
                                name="subject"
                                required>

                                <option value="">
                                    Select a subject
                                </option>

                                <option value="Room Reservation"
                                    <?= (($subject ?? '') === "Room Reservation") ? "selected" : "" ?>>
                                    Room Reservation
                                </option>

                                <option value="Sauna"
                                    <?= (($subject ?? '') === "Sauna") ? "selected" : "" ?>>
                                    Sauna
                                </option>

                                <option value="Massage"
                                    <?= (($subject ?? '') === "Massage") ? "selected" : "" ?>>
                                    Massage
                                </option>

                                <option value="General Enquiry"
                                    <?= (($subject ?? '') === "General Enquiry") ? "selected" : "" ?>>
                                    General Enquiry
                                </option>

                                <option value="Other"
                                    <?= (($subject ?? '') === "Other") ? "selected" : "" ?>>
                                    Other
                                </option>

                            </select>

                        </div>


                    </div>



                    <div class="form-group">

                        <label>
                            Message
                        </label>

                        <textarea
                            name="message"
                            placeholder="Tell us how we can help you..."
                            required
                        ><?= htmlspecialchars($message ?? '') ?></textarea>

                    </div>



                    <button
                        type="submit"
                        class="submit-btn">

                        Send Message

                        <i class="fa-solid fa-paper-plane"></i>

                    </button>


                </form>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     LOCATION
===================================================== -->

<section class="location-section">

    <div class="container">

        <div class="location-grid">


            <div class="location-content">

                <span class="section-label">
                    FIND US
                </span>

                <h2>
                    Your Peaceful
                    <span>Escape Awaits.</span>
                </h2>

                <p>
                    Located in a peaceful and convenient
                    setting, Triple Guest House offers a
                    comfortable environment where you can
                    relax, recharge and enjoy your stay.
                </p>

                <p>
                    Use the map to find us or contact our
                    team for directions.
                </p>

                <a href="#"
                   class="direction-btn">

                    <i class="fa-solid fa-location-arrow"></i>

                    Get Directions

                </a>

            </div>


            <div class="map-box">

                <iframe
                    src="https://www.google.com/maps?q=Rwanda&output=embed"
                    loading="lazy"
                    allowfullscreen>
                </iframe>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="contact-cta">

    <div class="cta-content">

        <span class="section-label">
            READY TO RELAX?
        </span>

        <h2>
            Your Stay Starts Here.
        </h2>

        <p>
            Book your room and experience the comfort,
            hospitality and wellness of Triple Guest House.
        </p>

        <div class="cta-buttons">

            <a href="booking.php"
               class="cta-btn primary">

                Book Your Stay

                <i class="fa-solid fa-arrow-right"></i>

            </a>


            <a href="https://wa.me/250784599080"
               target="_blank"
               rel="noopener noreferrer"
               class="cta-btn secondary">

                <i class="fa-brands fa-whatsapp"></i>

                WhatsApp Us

            </a>

        </div>

    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="container footer-grid">


        <div class="footer-brand">

            <a href="index.php"
               class="logo">

                <img
                    src="images/logo.jpeg"
                    alt="Triple Guest House Logo">

            </a>

            <p>
                Comfort, hospitality and relaxation.
                Your peaceful stay starts here.
            </p>


            <div class="socials">

                <a href="https://www.facebook.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Facebook">

                    <i class="fa-brands fa-facebook-f"></i>

                </a>


                <a href="https://www.instagram.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Instagram">

                    <i class="fa-brands fa-instagram"></i>

                </a>


                <a href="https://wa.me/250784599080"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="WhatsApp">

                    <i class="fa-brands fa-whatsapp"></i>

                </a>


                <a href="https://www.tiktok.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="TikTok">

                    <i class="fa-brands fa-tiktok"></i>

                </a>


                <a href="https://www.youtube.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="YouTube">

                    <i class="fa-brands fa-youtube"></i>

                </a>

            </div>

        </div>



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



        <div>

            <h3 class="footer-title">
                Services
            </h3>

            <div class="footer-links">

                <a href="#">
                    Accommodation
                </a>

                <a href="#">
                    Sauna
                </a>

                <a href="#">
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
     FLOATING WHATSAPP
===================================================== -->

<a href="https://wa.me/250784599080"
   class="whatsapp"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">

    <i class="fa-brands fa-whatsapp"></i>

</a>



<!-- =====================================================
     CONTACT JAVASCRIPT
===================================================== -->

<script>

const navbar = document.getElementById("navbar");

if (navbar) {

    window.addEventListener("scroll", function () {

        if (window.scrollY > 80) {

            navbar.classList.add("scrolled");

        } else {

            navbar.classList.remove("scrolled");

        }

    });

}



const menuBtn = document.getElementById("menuBtn");

const navLinks = document.getElementById("navLinks");


if (menuBtn && navLinks) {

    menuBtn.addEventListener("click", function () {

        navLinks.classList.toggle("mobile-open");

    });

}


/*
|--------------------------------------------------------------------------
| IMPORTANT
|--------------------------------------------------------------------------
| There is NO event.preventDefault() here.
|
| The form must be allowed to submit normally to PHP.
|
| PHP saves the message into contact_messages.
|--------------------------------------------------------------------------
*/

</script>


</body>

</html>
```
