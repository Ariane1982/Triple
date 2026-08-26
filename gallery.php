
<?php

require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| FETCH GALLERY FROM DATABASE
|--------------------------------------------------------------------------
| The frontend now uses the same gallery records managed
| from admin/gallery/.
|--------------------------------------------------------------------------
*/

$galleryItems = [];

$sql = "
    SELECT
        id,
        title,
        description,
        image,
        category,
        status
    FROM gallery
    WHERE status = 'available'
    ORDER BY id DESC
";

$result = $conn->query($sql);

if ($result) {

    while ($row = $result->fetch_assoc()) {

        /*
        |--------------------------------------------------------------------------
        | NORMALIZE CATEGORY
        |--------------------------------------------------------------------------
        | This allows the frontend filters to work even if older
        | admin records contain values such as:
        |
        | Rooms
        | Sauna & Wellness
        | Property
        | Other
        |--------------------------------------------------------------------------
        */

        $rawCategory = strtolower(trim($row['category'] ?? ''));

        switch ($rawCategory) {

            case 'rooms':
            case 'room':
                $category = 'rooms';
                $categoryLabel = 'Rooms';
                break;

            case 'wellness':
            case 'sauna':
            case 'sauna & wellness':
            case 'sauna and wellness':
                $category = 'wellness';
                $categoryLabel = 'Wellness';
                break;

            case 'exterior':
            case 'property':
                $category = 'exterior';
                $categoryLabel = 'Exterior';
                break;

            case 'dining':
                $category = 'dining';
                $categoryLabel = 'Dining';
                break;

            case 'experience':
            case 'other':
                $category = 'experience';
                $categoryLabel = 'Experience';
                break;

            default:
                $category = 'experience';
                $categoryLabel = 'Experience';
                break;
        }


        /*
        |--------------------------------------------------------------------------
        | IMAGE PATH
        |--------------------------------------------------------------------------
        */

        $imageName = trim($row['image'] ?? '');

        if ($imageName !== '') {

            /*
             * New admin uploads
             */
            $imagePath = "images/gallery/" . $imageName;

        } else {

            /*
             * Fallback if no image exists
             */
            $imagePath = "images/1.jfif";

        }


        $galleryItems[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'image' => $imagePath,
            'category' => $category,
            'category_label' => $categoryLabel
        ];
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gallery | Triple Guest House</title>

    <meta name="description"
          content="Explore the rooms, facilities, sauna, massage and beautiful spaces at Triple Guest House.">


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


    <!-- GALLERY CSS -->

    <link rel="stylesheet"
          href="css/gallery.css">

</head>


<body>


<?php require_once "includes/navbar.php"; ?>


<!-- =====================================================
     HERO
===================================================== -->

<section class="page-hero">

    <div class="page-hero-content">

        <div class="page-label">
            EXPERIENCE TRIPLE
        </div>

        <h1>
            Our Gallery
        </h1>

        <p>
            Take a visual journey through the spaces,
            comfort and experiences waiting for you
            at Triple Guest House.
        </p>

        <div class="breadcrumb">

            <a href="index.php">
                Home
            </a>

            &nbsp; / &nbsp;

            Gallery

        </div>

    </div>

</section>


<!-- =====================================================
     GALLERY
===================================================== -->

<section class="gallery-section">

    <div class="container">


        <div class="gallery-intro">

            <span class="section-label">
                A GLIMPSE OF TRIPLE
            </span>

            <h2 class="section-title">

                See Where
                <span>You Belong.</span>

            </h2>

            <p>

                Explore our rooms, beautiful spaces and
                wellness facilities. Every image tells part
                of the Triple Guest House experience.

            </p>

        </div>


        <!-- =================================================
             FILTERS
        ================================================= -->

        <div class="filters">

            <button
                class="filter-btn active"
                data-filter="all"
            >
                All
            </button>


            <button
                class="filter-btn"
                data-filter="rooms"
            >
                Rooms
            </button>


            <button
                class="filter-btn"
                data-filter="exterior"
            >
                Exterior
            </button>


            <button
                class="filter-btn"
                data-filter="wellness"
            >
                Wellness
            </button>


            <button
                class="filter-btn"
                data-filter="dining"
            >
                Dining
            </button>


            <button
                class="filter-btn"
                data-filter="experience"
            >
                Experience
            </button>

        </div>


        <!-- =================================================
             FEATURED GALLERY
        ================================================= -->

        <div class="featured-gallery">


            <?php if (!empty($galleryItems)): ?>


                <?php
                /*
                 * First gallery item becomes the large featured image.
                 */
                $featuredMain = $galleryItems[0];
                ?>


                <div
                    class="gallery-item"
                    data-category="<?= htmlspecialchars($featuredMain['category']) ?>"
                    data-title="<?= htmlspecialchars($featuredMain['title']) ?>"
                    data-image="<?= htmlspecialchars($featuredMain['image']) ?>"
                >

                    <img
                        src="<?= htmlspecialchars($featuredMain['image']) ?>"
                        alt="<?= htmlspecialchars($featuredMain['title']) ?>"
                    >


                    <div class="gallery-overlay">

                        <div class="overlay-content">

                            <span>
                                <?= htmlspecialchars($featuredMain['category_label']) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($featuredMain['title']) ?>
                            </h3>

                        </div>


                        <div class="zoom-icon">

                            <i class="fa-solid fa-expand"></i>

                        </div>

                    </div>

                </div>


                <!-- SIDE FEATURED -->

                <div class="featured-side">


                    <?php

                    $sideItems = array_slice(
                        $galleryItems,
                        1,
                        2
                    );

                    ?>


                    <?php foreach ($sideItems as $item): ?>


                        <div
                            class="gallery-item"
                            data-category="<?= htmlspecialchars($item['category']) ?>"
                            data-title="<?= htmlspecialchars($item['title']) ?>"
                            data-image="<?= htmlspecialchars($item['image']) ?>"
                        >

                            <img
                                src="<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['title']) ?>"
                            >


                            <div class="gallery-overlay">

                                <div class="overlay-content">

                                    <span>
                                        <?= htmlspecialchars($item['category_label']) ?>
                                    </span>

                                    <h3>
                                        <?= htmlspecialchars($item['title']) ?>
                                    </h3>

                                </div>


                                <div class="zoom-icon">

                                    <i class="fa-solid fa-expand"></i>

                                </div>

                            </div>

                        </div>


                    <?php endforeach; ?>


                </div>


            <?php endif; ?>


        </div>


        <!-- =================================================
             MORE GALLERY
        ================================================= -->

        <div class="gallery-grid">


            <?php

            /*
             * Items after the first three are displayed
             * in the existing gallery grid.
             */

            $remainingItems = array_slice(
                $galleryItems,
                3
            );

            ?>


            <?php foreach ($remainingItems as $index => $item): ?>


                <?php

                /*
                 * Preserve the existing masonry-style classes.
                 */

                $classes = "gallery-item";

                if ($index % 4 === 0) {
                    $classes .= " tall";
                }

                elseif ($index % 4 === 2) {
                    $classes .= " short";
                }

                ?>


                <div
                    class="<?= $classes ?>"
                    data-category="<?= htmlspecialchars($item['category']) ?>"
                    data-title="<?= htmlspecialchars($item['title']) ?>"
                    data-image="<?= htmlspecialchars($item['image']) ?>"
                >


                    <img
                        src="<?= htmlspecialchars($item['image']) ?>"
                        alt="<?= htmlspecialchars($item['title']) ?>"
                    >


                    <div class="gallery-overlay">


                        <div class="overlay-content">

                            <span>
                                <?= htmlspecialchars($item['category_label']) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($item['title']) ?>
                            </h3>

                        </div>


                        <div class="zoom-icon">

                            <i class="fa-solid fa-expand"></i>

                        </div>


                    </div>


                </div>


            <?php endforeach; ?>


        </div>


        <?php if (empty($galleryItems)): ?>


            <div
                style="
                    text-align:center;
                    padding:70px 20px;
                    color:#777;
                "
            >

                <i
                    class="fa-solid fa-images"
                    style="
                        font-size:40px;
                        margin-bottom:15px;
                    "
                ></i>

                <h3>
                    Gallery Coming Soon
                </h3>

                <p>
                    Our gallery is currently being updated.
                    Please check back soon.
                </p>

            </div>


        <?php endif; ?>


        <!-- =================================================
             EXPERIENCE BANNER
        ================================================= -->

        <div class="experience-banner">

            <div class="experience-banner-content">

                <span class="section-label">
                    EXPERIENCE IT YOURSELF
                </span>

                <h2>
                    Pictures Are Only The Beginning.
                </h2>

                <p>
                    Come experience the comfort, peaceful
                    surroundings and wellness services of
                    Triple Guest House in person.
                </p>

                <a
                    href="booking.php"
                    class="book-btn"
                >

                    Book Your Stay

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>


    </div>

</section>


<!-- =====================================================
     LIGHTBOX
===================================================== -->

<div
    class="lightbox"
    id="lightbox"
>


    <button
        class="lightbox-close"
        id="lightboxClose"
    >

        <i class="fa-solid fa-xmark"></i>

    </button>


    <button
        class="lightbox-prev"
        id="lightboxPrev"
    >

        <i class="fa-solid fa-chevron-left"></i>

    </button>


    <img
        src=""
        alt=""
        class="lightbox-image"
        id="lightboxImage"
    >


    <button
        class="lightbox-next"
        id="lightboxNext"
    >

        <i class="fa-solid fa-chevron-right"></i>

    </button>


    <div
        class="lightbox-caption"
        id="lightboxCaption"
    ></div>


</div>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="container footer-grid">


        <div class="footer-brand">

            <a
                href="index.php"
                class="logo"
            >

                <img
                    src="images/logo.jpeg"
                    alt="Triple Guest House Logo"
                >

            </a>


            <p>
                Comfort, hospitality and relaxation.
                Your peaceful stay starts here.
            </p>


            <div class="socials">

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <a href="#">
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

                <a href="sauna.php">
                    Sauna
                </a>

                <a href="sauna.php">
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
     WHATSAPP
===================================================== -->

<a
    href="https://wa.me/250784599080"
    class="whatsapp"
    target="_blank"
>

    <i class="fa-brands fa-whatsapp"></i>

</a>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>


/* =====================================================
   NAVBAR
===================================================== */

const navbar =
    document.getElementById("navbar");


if (navbar) {

    window.addEventListener(
        "scroll",
        function () {

            if (window.scrollY > 80) {

                navbar.classList.add(
                    "scrolled"
                );

            } else {

                navbar.classList.remove(
                    "scrolled"
                );

            }

        }
    );

}


const menuBtn =
    document.getElementById("menuBtn");

const navLinks =
    document.getElementById("navLinks");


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


/* =====================================================
   GALLERY FILTER
===================================================== */

const filterButtons =
    document.querySelectorAll(
        ".filter-btn"
    );


const galleryItems =
    document.querySelectorAll(
        ".gallery-item"
    );


filterButtons.forEach(
    function (button) {

        button.addEventListener(
            "click",
            function () {

                const filter =
                    this.getAttribute(
                        "data-filter"
                    );


                filterButtons.forEach(
                    function (btn) {

                        btn.classList.remove(
                            "active"
                        );

                    }
                );


                this.classList.add(
                    "active"
                );


                galleryItems.forEach(
                    function (item) {

                        const category =
                            item.getAttribute(
                                "data-category"
                            );


                        if (
                            filter === "all" ||
                            category === filter
                        ) {

                            item.classList.remove(
                                "hide"
                            );

                        } else {

                            item.classList.add(
                                "hide"
                            );

                        }

                    }
                );

            }
        );

    }
);


/* =====================================================
   LIGHTBOX
===================================================== */

const lightbox =
    document.getElementById(
        "lightbox"
    );


const lightboxImage =
    document.getElementById(
        "lightboxImage"
    );


const lightboxCaption =
    document.getElementById(
        "lightboxCaption"
    );


const closeButton =
    document.getElementById(
        "lightboxClose"
    );


const previousButton =
    document.getElementById(
        "lightboxPrev"
    );


const nextButton =
    document.getElementById(
        "lightboxNext"
    );


let currentIndex = 0;


/* =====================================================
   VISIBLE ITEMS
===================================================== */

function getVisibleItems() {

    return Array.from(
        galleryItems
    ).filter(
        function (item) {

            return !item.classList.contains(
                "hide"
            );

        }
    );

}


/* =====================================================
   OPEN LIGHTBOX
===================================================== */

function openLightbox(item) {

    const visibleItems =
        getVisibleItems();


    currentIndex =
        visibleItems.indexOf(
            item
        );


    showImage();


    lightbox.classList.add(
        "active"
    );


    document.body.style.overflow =
        "hidden";

}


/* =====================================================
   SHOW IMAGE
===================================================== */

function showImage() {

    const visibleItems =
        getVisibleItems();


    if (!visibleItems.length) {
        return;
    }


    const item =
        visibleItems[currentIndex];


    const image =
        item.getAttribute(
            "data-image"
        );


    const title =
        item.getAttribute(
            "data-title"
        );


    lightboxImage.src =
        image;


    lightboxImage.alt =
        title;


    lightboxCaption.textContent =
        title;

}


/* =====================================================
   GALLERY CLICK
===================================================== */

galleryItems.forEach(
    function (item) {

        item.addEventListener(
            "click",
            function () {

                openLightbox(
                    this
                );

            }
        );

    }
);


/* =====================================================
   NEXT
===================================================== */

if (nextButton) {

    nextButton.addEventListener(
        "click",
        function () {

            const visibleItems =
                getVisibleItems();


            if (!visibleItems.length) {
                return;
            }


            currentIndex++;


            if (
                currentIndex >=
                visibleItems.length
            ) {

                currentIndex = 0;

            }


            showImage();

        }
    );

}


/* =====================================================
   PREVIOUS
===================================================== */

if (previousButton) {

    previousButton.addEventListener(
        "click",
        function () {

            const visibleItems =
                getVisibleItems();


            if (!visibleItems.length) {
                return;
            }


            currentIndex--;


            if (currentIndex < 0) {

                currentIndex =
                    visibleItems.length - 1;

            }


            showImage();

        }
    );

}


/* =====================================================
   CLOSE
===================================================== */

if (closeButton) {

    closeButton.addEventListener(
        "click",
        closeLightbox
    );

}


if (lightbox) {

    lightbox.addEventListener(
        "click",
        function (event) {

            if (
                event.target ===
                lightbox
            ) {

                closeLightbox();

            }

        }
    );

}


function closeLightbox() {

    lightbox.classList.remove(
        "active"
    );


    document.body.style.overflow =
        "";

}


/* =====================================================
   KEYBOARD
===================================================== */

document.addEventListener(
    "keydown",
    function (event) {

        if (
            !lightbox ||
            !lightbox.classList.contains(
                "active"
            )
        ) {

            return;

        }


        if (
            event.key === "Escape"
        ) {

            closeLightbox();

        }


        if (
            event.key === "ArrowRight"
        ) {

            nextButton.click();

        }


        if (
            event.key === "ArrowLeft"
        ) {

            previousButton.click();

        }

    }
);

</script>


</body>

</html>
