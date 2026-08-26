<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<style>
/* =====================================================
   TRIPLE GUEST HOUSE - GLOBAL NAVBAR
===================================================== */

.site-navbar {
    width: 100%;
    background: #123c2a;
    position: relative;
    z-index: 1000;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12);
}

.site-navbar .nav-container {
    width: min(1200px, 90%);
    min-height: 82px;
    margin: auto;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 30px;
}

/* LOGO */

.site-navbar .nav-logo {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.site-navbar .nav-logo img {
    width: 150px;
    max-height: 58px;
    object-fit: contain;
}

/* NAVIGATION */

.site-navbar .nav-menu {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 30px;
    margin-left: auto;
}

.site-navbar .nav-menu a {
    position: relative;

    color: #ffffff;

    font-family: "Poppins", sans-serif;
    font-size: 11px;
    font-weight: 500;

    text-decoration: none;

    padding: 10px 0;

    transition: all 0.3s ease;
}

.site-navbar .nav-menu a::after {
    content: "";

    position: absolute;

    left: 0;
    bottom: 2px;

    width: 0;
    height: 2px;

    background: #bde3cc;

    transition: width 0.3s ease;
}

.site-navbar .nav-menu a:hover {
    color: #bde3cc;
}

.site-navbar .nav-menu a:hover::after,
.site-navbar .nav-menu a.active::after {
    width: 100%;
}

.site-navbar .nav-menu a.active {
    color: #bde3cc;
}

/* BOOK BUTTON */

.site-navbar .nav-book {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    background: #ffffff;
    color: #123c2a;

    padding: 13px 21px;

    font-family: "Poppins", sans-serif;
    font-size: 9px;
    font-weight: 700;

    letter-spacing: 1px;
    text-transform: uppercase;

    text-decoration: none;

    white-space: nowrap;

    transition: all 0.3s ease;
}

.site-navbar .nav-book:hover {
    background: #bde3cc;
    color: #123c2a;
    transform: translateY(-2px);
}

/* MOBILE BUTTON */

.site-navbar .nav-toggle {
    display: none;

    width: 42px;
    height: 42px;

    border: 1px solid rgba(255,255,255,0.25);

    background: transparent;
    color: #ffffff;

    cursor: pointer;

    font-size: 18px;
}

/* MOBILE MENU */

.site-mobile-menu {
    display: none;

    background: #0c3021;

    border-top: 1px solid rgba(255,255,255,0.08);

    padding: 15px 5%;
}

.site-mobile-menu a {
    display: block;

    color: #ffffff;

    padding: 13px 0;

    border-bottom: 1px solid rgba(255,255,255,0.08);

    font-family: "Poppins", sans-serif;
    font-size: 11px;

    text-decoration: none;
}

.site-mobile-menu a:last-child {
    border-bottom: none;
}

.site-mobile-menu a.active {
    color: #bde3cc;
}

.site-mobile-menu .mobile-book {
    display: inline-flex;

    margin-top: 15px;

    background: #ffffff;
    color: #123c2a;

    padding: 12px 20px;

    font-size: 9px;
    font-weight: 700;

    text-transform: uppercase;
    letter-spacing: 1px;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 950px) {

    .site-navbar .nav-menu {
        gap: 20px;
    }

    .site-navbar .nav-menu a {
        font-size: 10px;
    }

    .site-navbar .nav-book {
        padding: 12px 16px;
    }

}


@media (max-width: 800px) {

    .site-navbar .nav-menu,
    .site-navbar .nav-book {
        display: none;
    }

    .site-navbar .nav-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .site-mobile-menu.show {
        display: block;
    }

}


@media (max-width: 500px) {

    .site-navbar .nav-container {
        min-height: 75px;
    }

    .site-navbar .nav-logo img {
        width: 125px;
    }

}
</style>


<header class="site-navbar">

    <div class="nav-container">

        <!-- LOGO -->

        <a href="index.php" class="nav-logo">

            <img
                src="images/logo.jpeg"
                alt="Triple Guest House"
            >

        </a>


        <!-- DESKTOP NAVIGATION -->

        <nav class="nav-menu">

            <a
                href="index.php"
                class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"
            >
                Home
            </a>


            <a
                href="about.php"
                class="<?= $currentPage === 'about.php' ? 'active' : '' ?>"
            >
                About Us
            </a>


            <a
                href="rooms.php"
                class="<?= $currentPage === 'rooms.php' ? 'active' : '' ?>"
            >
                Rooms
            </a>


            <a
                href="sauna.php"
                class="<?= $currentPage === 'sauna.php' ? 'active' : '' ?>"
            >
                Sauna
            </a>


            <a
                href="gallery.php"
                class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>"
            >
                Gallery
            </a>


            <a
                href="contact.php"
                class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>"
            >
                Contact Us
            </a>

        </nav>


        <!-- BOOK BUTTON -->

        <a href="booking.php" class="nav-book">

            Book Now

            <i class="fa-solid fa-arrow-right"></i>

        </a>


        <!-- MOBILE BUTTON -->

        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Open navigation"
        >

            <i class="fa-solid fa-bars"></i>

        </button>

    </div>


    <!-- MOBILE NAVIGATION -->

    <div class="site-mobile-menu" id="mobileMenu">

        <a
            href="index.php"
            class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"
        >
            Home
        </a>


        <a
            href="about.php"
            class="<?= $currentPage === 'about.php' ? 'active' : '' ?>"
        >
            About Us
        </a>


        <a
            href="rooms.php"
            class="<?= $currentPage === 'rooms.php' ? 'active' : '' ?>"
        >
            Rooms
        </a>


        <a
            href="sauna.php"
            class="<?= $currentPage === 'sauna.php' ? 'active' : '' ?>"
        >
            Sauna
        </a>


        <a
            href="gallery.php"
            class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>"
        >
            Gallery
        </a>


        <a
            href="contact.php"
            class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>"
        >
            Contact Us
        </a>


        <a
            href="booking.php"
            class="mobile-book"
        >
            Book Now
        </a>

    </div>

</header>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("navToggle");
    const mobileMenu = document.getElementById("mobileMenu");

    if (toggle && mobileMenu) {

        toggle.addEventListener("click", function () {

            mobileMenu.classList.toggle("show");

            const icon = toggle.querySelector("i");

            if (mobileMenu.classList.contains("show")) {

                icon.classList.remove("fa-bars");
                icon.classList.add("fa-xmark");

            } else {

                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");

            }

        });

    }

});

</script>