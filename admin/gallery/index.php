<?php

session_start();

require_once "../../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$sql = "
    SELECT
        id,
        title,
        description,
        image,
        category,
        status,
        created_at
    FROM gallery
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

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Gallery | Triple Guest House Admin</title>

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

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family: "Poppins", sans-serif;

    background: #f4f7f5;

    color: #26372e;
}


/* =====================================================
   LAYOUT
===================================================== */

.admin-wrapper {

    display: flex;

    min-height: 100vh;
}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {

    width: 250px;

    background: #123c2a;

    min-height: 100vh;

    position: fixed;

    left: 0;

    top: 0;

    bottom: 0;

    z-index: 1000;

    padding: 25px 18px;
}

.sidebar-logo {

    text-align: center;

    padding-bottom: 25px;

    border-bottom:
        1px solid rgba(255,255,255,.12);

    margin-bottom: 25px;
}

.sidebar-logo img {

    width: 145px;

    max-height: 60px;

    object-fit: contain;
}

.sidebar-title {

    color: #bde3cc;

    font-size: 9px;

    text-align: center;

    letter-spacing: 3px;

    margin-top: 8px;

    text-transform: uppercase;
}


/* MENU */

.sidebar-menu {

    display: flex;

    flex-direction: column;

    gap: 5px;
}

.sidebar-menu a {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 13px 15px;

    color: #c7d8ce;

    font-size: 11px;

    border-radius: 4px;

    transition: .25s;
}

.sidebar-menu a i {

    width: 18px;

    text-align: center;

    font-size: 13px;
}

.sidebar-menu a:hover {

    background:
        rgba(255,255,255,.08);

    color: #fff;
}

.sidebar-menu a.active {

    background: #2f8055;

    color: #fff;
}


/* =====================================================
   MAIN
===================================================== */

.main-content {

    margin-left: 250px;

    width: calc(100% - 250px);

    min-height: 100vh;
}


/* =====================================================
   TOPBAR
===================================================== */

.topbar {

    height: 75px;

    background: #fff;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 35px;

    border-bottom:
        1px solid #e4ebe6;

    position: sticky;

    top: 0;

    z-index: 100;
}

.page-title {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 25px;
}

.page-subtitle {

    color: #89958e;

    font-size: 9px;

    margin-top: 2px;
}

.admin-profile {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #123c2a;

    font-size: 10px;

    font-weight: 600;
}

.admin-profile i {

    width: 35px;

    height: 35px;

    background: #e9f3ed;

    color: #2f8055;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;
}


/* =====================================================
   CONTENT
===================================================== */

.content {

    padding: 35px;
}


/* =====================================================
   HEADER
===================================================== */

.content-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 28px;
}

.content-heading small {

    color: #2f8055;

    font-size: 8px;

    letter-spacing: 3px;

    font-weight: 600;

    text-transform: uppercase;
}

.content-heading h2 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 30px;

    margin-top: 5px;
}

.add-button {

    display: inline-flex;

    align-items: center;

    gap: 9px;

    background: #123c2a;

    color: #fff;

    padding: 13px 19px;

    font-size: 10px;

    font-weight: 600;

    border: none;

    cursor: pointer;

    text-decoration: none;

    transition: .25s;
}

.add-button:hover {

    background: #2f8055;
}


/* =====================================================
   FILTER CARD
===================================================== */

.filter-card {

    background: #fff;

    border: 1px solid #e4ebe6;

    padding: 20px;

    margin-bottom: 25px;

    display: flex;

    gap: 15px;

    align-items: center;

    flex-wrap: wrap;
}

.search-box {

    position: relative;

    flex: 1;

    min-width: 220px;
}

.search-box i {

    position: absolute;

    left: 13px;

    top: 50%;

    transform: translateY(-50%);

    color: #89958e;

    font-size: 12px;
}

.search-box input {

    width: 100%;

    height: 42px;

    border: 1px solid #dce5df;

    padding: 0 15px 0 38px;

    outline: none;

    font-family: "Poppins", sans-serif;

    font-size: 10px;
}

.search-box input:focus {

    border-color: #2f8055;
}

.filter-select {

    height: 42px;

    border: 1px solid #dce5df;

    padding: 0 15px;

    min-width: 180px;

    outline: none;

    font-family: "Poppins", sans-serif;

    font-size: 10px;

    color: #536159;

    background: #fff;
}


/* =====================================================
   TABLE CARD
===================================================== */

.table-card {

    background: #fff;

    border:
        1px solid #e4ebe6;

    overflow: hidden;
}

.table-responsive {

    width: 100%;

    overflow-x: auto;
}

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 950px;
}

thead {

    background: #f2f6f3;
}

th {

    text-align: left;

    padding: 15px 18px;

    color: #506058;

    font-size: 8px;

    letter-spacing: 1px;

    text-transform: uppercase;

    font-weight: 600;

    border-bottom:
        1px solid #e1e9e3;
}

td {

    padding: 15px 18px;

    border-bottom:
        1px solid #edf1ee;

    color: #66736c;

    font-size: 10px;

    vertical-align: middle;
}

tbody tr {

    transition: .2s;
}

tbody tr:hover {

    background: #fafcfb;
}


/* =====================================================
   IMAGE
===================================================== */

.gallery-thumb {

    width: 75px;

    height: 55px;

    object-fit: cover;

    display: block;

    border-radius: 3px;

    background: #eaf0ec;
}

.no-image {

    width: 75px;

    height: 55px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #edf2ef;

    color: #8a968f;

    font-size: 18px;
}


/* =====================================================
   TITLE
===================================================== */

.gallery-title {

    color: #123c2a;

    font-weight: 600;

    font-size: 11px;
}

.gallery-description {

    color: #8a958f;

    font-size: 8px;

    margin-top: 3px;

    max-width: 250px;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}


/* =====================================================
   CATEGORY
===================================================== */

.category {

    display: inline-block;

    padding: 6px 10px;

    background: #edf6f0;

    color: #2f8055;

    font-size: 8px;

    font-weight: 600;

    border-radius: 20px;
}


/* =====================================================
   STATUS
===================================================== */

.status {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    font-size: 8px;

    font-weight: 600;

    text-transform: uppercase;
}

.status.available {

    color: #2f8055;
}

.status.unavailable {

    color: #a65353;
}

.status i {

    font-size: 6px;
}


/* =====================================================
   ACTIONS
===================================================== */

.actions {

    display: flex;

    gap: 7px;
}

.action-btn {

    width: 32px;

    height: 32px;

    display: flex;

    align-items: center;

    justify-content: center;

    border: none;

    text-decoration: none;

    font-size: 10px;

    transition: .2s;
}

.edit-btn {

    background: #edf4ef;

    color: #2f8055;
}

.edit-btn:hover {

    background: #2f8055;

    color: #fff;
}

.delete-btn {

    background: #f8eeee;

    color: #a65353;
}

.delete-btn:hover {

    background: #a65353;

    color: #fff;
}


/* =====================================================
   EMPTY STATE
===================================================== */

.empty-state {

    text-align: center;

    padding: 75px 25px;
}

.empty-state i {

    width: 70px;

    height: 70px;

    background: #edf5ef;

    color: #2f8055;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 20px;

    font-size: 25px;
}

.empty-state h3 {

    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 24px;

    margin-bottom: 7px;
}

.empty-state p {

    color: #89958e;

    font-size: 10px;

    margin-bottom: 20px;
}


/* =====================================================
   MOBILE
===================================================== */

.mobile-menu {

    display: none;

    border: none;

    background: transparent;

    color: #123c2a;

    font-size: 20px;

    cursor: pointer;
}


@media(max-width:900px) {

    .sidebar {

        transform: translateX(-100%);

        transition: .3s;
    }

    .sidebar.mobile-open {

        transform: translateX(0);
    }

    .main-content {

        margin-left: 0;

        width: 100%;
    }

    .mobile-menu {

        display: block;
    }

    .content {

        padding: 25px 20px;
    }

}


@media(max-width:600px) {

    .topbar {

        padding: 0 20px;
    }

    .page-title {

        font-size: 21px;
    }

    .content-header {

        align-items: flex-start;

        flex-direction: column;

        gap: 18px;
    }

    .add-button {

        width: 100%;

        justify-content: center;
    }

    .filter-card {

        flex-direction: column;

        align-items: stretch;
    }

    .search-box {

        width: 100%;
    }

    .filter-select {

        width: 100%;
    }

}

</style>

</head>


<body>


<div class="admin-wrapper">


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar" id="sidebar">


    <div class="sidebar-logo">

        <img
            src="../../images/logo.jpeg"
            alt="Triple Guest House">

        <div class="sidebar-title">
            Administration
        </div>

    </div>


    <nav class="sidebar-menu">


        <a href="../dashboard.php">

            <i class="fa-solid fa-chart-line"></i>

            Dashboard

        </a>


        <a href="../rooms/index.php">

            <i class="fa-solid fa-bed"></i>

            Rooms

        </a>


        <a href="../wellness/index.php">

            <i class="fa-solid fa-spa"></i>

            Sauna & Wellness

        </a>


        <a
            href="index.php"
            class="active"
        >

            <i class="fa-solid fa-images"></i>

            Gallery

        </a>


        <a href="../bookings/index.php">

            <i class="fa-solid fa-calendar-check"></i>

            Bookings

        </a>


        <a href="../users/index.php">

            <i class="fa-solid fa-users"></i>

            Users

        </a>


        <a href="../settings.php">

            <i class="fa-solid fa-gear"></i>

            Settings

        </a>


        <a href="../logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>


    </nav>

</aside>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="main-content">


    <!-- TOPBAR -->

    <header class="topbar">


        <div style="display:flex;align-items:center;gap:15px;">

            <button
                class="mobile-menu"
                id="mobileMenu"
            >

                <i class="fa-solid fa-bars"></i>

            </button>


            <div>

                <div class="page-title">
                    Gallery
                </div>

                <div class="page-subtitle">
                    Manage Triple Guest House images
                </div>

            </div>

        </div>


        <div class="admin-profile">

            <i class="fa-solid fa-user"></i>

            Administrator

        </div>


    </header>


    <!-- CONTENT -->

    <section class="content">


        <div class="content-header">


            <div class="content-heading">

                <small>
                    MEDIA MANAGEMENT
                </small>

                <h2>
                    Gallery
                </h2>

            </div>


            <a
                href="add.php"
                class="add-button"
            >

                <i class="fa-solid fa-plus"></i>

                Add Gallery Image

            </a>


        </div>


        <!-- FILTER -->

        <div class="filter-card">


            <div class="search-box">

                <i class="fa-solid fa-search"></i>

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search gallery..."
                >

            </div>


            <select
                id="categoryFilter"
                class="filter-select"
            >

                <option value="">
                    All Categories
                </option>

                <option value="Rooms">
                    Rooms
                </option>

                <option value="Sauna & Wellness">
                    Sauna & Wellness
                </option>

                <option value="Property">
                    Property
                </option>

                <option value="Other">
                    Other
                </option>

            </select>


        </div>


        <!-- TABLE -->

        <div class="table-card">

            <div class="table-responsive">

                <table id="galleryTable">

                    <thead>

                        <tr>

                            <th>
                                Image
                            </th>

                            <th>
                                Title
                            </th>

                            <th>
                                Category
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Date Added
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>


<?php if ($result->num_rows > 0): ?>


<?php while ($row = $result->fetch_assoc()): ?>


<?php

$image =
    trim($row['image']);

$imagePath =
    "../../images/gallery/" .
    $image;

?>


<tr>


    <!-- IMAGE -->

    <td>

        <?php if (
            !empty($image)
            &&
            file_exists($imagePath)
        ): ?>

            <img
                src="<?= htmlspecialchars($imagePath) ?>"
                alt="<?= htmlspecialchars($row['title']) ?>"
                class="gallery-thumb"
            >

        <?php else: ?>

            <div class="no-image">

                <i class="fa-solid fa-image"></i>

            </div>

        <?php endif; ?>

    </td>


    <!-- TITLE -->

    <td>

        <div class="gallery-title">

            <?= htmlspecialchars(
                $row['title']
            ) ?>

        </div>


        <?php if (
            !empty($row['description'])
        ): ?>

            <div class="gallery-description">

                <?= htmlspecialchars(
                    $row['description']
                ) ?>

            </div>

        <?php endif; ?>

    </td>


    <!-- CATEGORY -->

    <td>

        <span class="category">

            <?= htmlspecialchars(
                $row['category']
            ) ?>

        </span>

    </td>


    <!-- STATUS -->

    <td>

        <?php if (
            strtolower($row['status'])
            === 'available'
        ): ?>

            <span class="status available">

                <i class="fa-solid fa-circle"></i>

                Available

            </span>

        <?php else: ?>

            <span class="status unavailable">

                <i class="fa-solid fa-circle"></i>

                Unavailable

            </span>

        <?php endif; ?>

    </td>


    <!-- DATE -->

    <td>

        <?= date(
            "d M Y",
            strtotime(
                $row['created_at']
            )
        ) ?>

    </td>


    <!-- ACTIONS -->

    <td>

        <div class="actions">


            <a
                href="edit.php?id=<?= (int)$row['id'] ?>"
                class="action-btn edit-btn"
                title="Edit"
            >

                <i class="fa-solid fa-pen"></i>

            </a>


            <a
                href="delete.php?id=<?= (int)$row['id'] ?>"
                class="action-btn delete-btn"
                title="Delete"
                onclick="return confirm('Are you sure you want to delete this gallery image?');"
            >

                <i class="fa-solid fa-trash"></i>

            </a>


        </div>

    </td>


</tr>


<?php endwhile; ?>


<?php else: ?>


<tr>

    <td colspan="6">

        <div class="empty-state">

            <i class="fa-solid fa-images"></i>

            <h3>
                No Gallery Images Yet
            </h3>

            <p>
                Start building your gallery by uploading
                your first image.
            </p>


            <a
                href="add.php"
                class="add-button"
            >

                <i class="fa-solid fa-plus"></i>

                Add First Image

            </a>

        </div>

    </td>

</tr>


<?php endif; ?>


                    </tbody>

                </table>

            </div>

        </div>


    </section>


</main>


</div>


<script>

/* =====================================================
   MOBILE SIDEBAR
===================================================== */

const mobileMenu =
    document.getElementById("mobileMenu");

const sidebar =
    document.getElementById("sidebar");

if (mobileMenu) {

    mobileMenu.addEventListener(
        "click",
        function () {

            sidebar.classList.toggle(
                "mobile-open"
            );

        }
    );

}


/* =====================================================
   SEARCH
===================================================== */

const searchInput =
    document.getElementById("searchInput");

const categoryFilter =
    document.getElementById("categoryFilter");

const tableRows =
    document.querySelectorAll(
        "#galleryTable tbody tr"
    );


function filterGallery() {

    const search =
        searchInput.value
        .toLowerCase()
        .trim();

    const category =
        categoryFilter.value
        .toLowerCase()
        .trim();


    tableRows.forEach(function(row) {

        const text =
            row.textContent
            .toLowerCase();

        const matchesSearch =
            text.includes(search);

        const matchesCategory =
            !category ||
            text.includes(category);

        if (
            matchesSearch &&
            matchesCategory
        ) {

            row.style.display = "";

        } else {

            row.style.display = "none";

        }

    });

}


searchInput.addEventListener(
    "input",
    filterGallery
);

categoryFilter.addEventListener(
    "change",
    filterGallery
);

</script>


</body>

</html>