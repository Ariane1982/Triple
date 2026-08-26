
<?php
session_start();

require_once "../../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

/* =========================================================
   FETCH WELLNESS DATA
========================================================= */

$sql = "SELECT id, title, description, price, image, status, created_at
        FROM wellness
        ORDER BY id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}

$wellness = [];

while ($row = $result->fetch_assoc()) {
    $wellness[] = $row;
}

/* =========================================================
   STATISTICS
========================================================= */

$totalWellness = count($wellness);
$available = 0;
$unavailable = 0;

foreach ($wellness as $item) {
    if ($item['status'] === 'available') {
        $available++;
    } else {
        $unavailable++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Sauna & Wellness | Triple Guest House Admin</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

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

:root {

    --primary: #2f8055;
    --primary-dark: #123c2a;
    --primary-light: #bde3cc;

    --background: #f5f8f6;
    --white: #ffffff;

    --text: #17221c;
    --muted: #718078;

    --border: #e2ebe5;

    --success: #2f8055;
    --success-bg: #e8f5ed;

    --danger: #c94b4b;
    --danger-bg: #fcecec;
}

body {

    font-family: "Poppins", sans-serif;

    background: var(--background);

    color: var(--text);

    min-height: 100vh;
}

a {
    text-decoration: none;
    color: inherit;
}

button {
    font-family: inherit;
}


/* =========================================================
   LAYOUT
========================================================= */

.admin-layout {

    min-height: 100vh;

    display: flex;
}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {

    width: 255px;

    min-height: 100vh;

    position: fixed;

    left: 0;
    top: 0;
    bottom: 0;

    background: var(--primary-dark);

    color: white;

    z-index: 1000;

    display: flex;

    flex-direction: column;

    transition: transform .3s ease;
}


/* LOGO */

.sidebar-brand {

    height: 82px;

    display: flex;

    align-items: center;

    padding: 0 24px;

    border-bottom:
        1px solid rgba(255,255,255,.08);
}

.brand-icon {

    width: 38px;
    height: 38px;

    border-radius: 10px;

    background: rgba(189,227,204,.12);

    color: var(--primary-light);

    display: flex;

    align-items: center;

    justify-content: center;

    margin-right: 11px;

    font-size: 16px;
}

.brand-text h2 {

    font-family: "Playfair Display", serif;

    font-size: 18px;

    font-weight: 600;

    line-height: 1.1;
}

.brand-text span {

    display: block;

    margin-top: 4px;

    color: #a7b9af;

    font-size: 8px;

    letter-spacing: 1.5px;

    text-transform: uppercase;
}


/* MENU */

.sidebar-menu {

    padding: 22px 14px;

    flex: 1;

    overflow-y: auto;
}

.menu-label {

    color: #81958b;

    font-size: 8px;

    font-weight: 600;

    letter-spacing: 1.5px;

    text-transform: uppercase;

    padding: 0 12px;

    margin-bottom: 9px;
}

.menu-link {

    height: 43px;

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 0 12px;

    margin-bottom: 4px;

    border-radius: 8px;

    color: #b5c4bc;

    font-size: 11px;

    transition: .2s ease;
}

.menu-link i {

    width: 18px;

    text-align: center;

    font-size: 13px;
}

.menu-link:hover {

    color: white;

    background: rgba(255,255,255,.06);
}

.menu-link.active {

    color: white;

    background: rgba(189,227,204,.13);

    border-left: 3px solid var(--primary-light);

    padding-left: 9px;
}

.menu-link.active i {

    color: var(--primary-light);
}


/* LOGOUT */

.sidebar-bottom {

    padding: 15px 14px;

    border-top:
        1px solid rgba(255,255,255,.08);
}

.logout-link {

    color: #e4aaa8 !important;
}


/* =========================================================
   MAIN
========================================================= */

.main {

    width: calc(100% - 255px);

    margin-left: 255px;

    min-height: 100vh;
}


/* =========================================================
   TOPBAR
========================================================= */

.topbar {

    height: 72px;

    background: var(--white);

    border-bottom: 1px solid var(--border);

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 32px;

    position: sticky;

    top: 0;

    z-index: 500;
}

.topbar-left {

    display: flex;

    align-items: center;

    gap: 15px;
}

.menu-toggle {

    display: none;

    width: 38px;
    height: 38px;

    border: 1px solid var(--border);

    border-radius: 8px;

    background: white;

    color: var(--primary-dark);

    cursor: pointer;
}

.breadcrumb {

    font-size: 10px;

    color: var(--muted);
}

.breadcrumb strong {

    color: var(--primary-dark);

    font-weight: 600;
}


/* ADMIN */

.admin-profile {

    display: flex;

    align-items: center;

    gap: 10px;
}

.profile-avatar {

    width: 35px;
    height: 35px;

    border-radius: 50%;

    background: var(--primary-light);

    color: var(--primary-dark);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 12px;
}

.profile-details strong {

    display: block;

    font-size: 10px;

    font-weight: 600;
}

.profile-details span {

    display: block;

    font-size: 8px;

    color: var(--muted);

    margin-top: 2px;
}


/* =========================================================
   CONTENT
========================================================= */

.content {

    padding: 32px;

    max-width: 1500px;

    margin: auto;
}


/* HEADER */

.page-header {

    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 26px;
}

.page-kicker {

    color: var(--primary);

    font-size: 8px;

    font-weight: 700;

    letter-spacing: 2px;

    text-transform: uppercase;

    margin-bottom: 6px;
}

.page-header h1 {

    font-family: "Playfair Display", serif;

    color: var(--primary-dark);

    font-size: 32px;

    line-height: 1.1;

    font-weight: 600;
}

.page-header p {

    color: var(--muted);

    font-size: 10px;

    margin-top: 7px;
}

.add-button {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    background: var(--primary);

    color: white;

    padding: 11px 16px;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 600;

    transition: .2s ease;
}

.add-button:hover {

    background: var(--primary-dark);

    transform: translateY(-1px);
}


/* =========================================================
   STAT CARDS
========================================================= */

.stats-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.stat-card {

    background: var(--white);

    border: 1px solid var(--border);

    border-radius: 10px;

    padding: 19px 20px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.stat-label {

    color: var(--muted);

    font-size: 9px;

    margin-bottom: 5px;
}

.stat-value {

    color: var(--primary-dark);

    font-family: "Playfair Display", serif;

    font-size: 27px;

    font-weight: 600;
}

.stat-icon {

    width: 42px;
    height: 42px;

    border-radius: 9px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #edf6f0;

    color: var(--primary);

    font-size: 14px;
}

.stat-card.danger .stat-icon {

    background: var(--danger-bg);

    color: var(--danger);
}


/* =========================================================
   TABLE CARD
========================================================= */

.table-card {

    background: var(--white);

    border: 1px solid var(--border);

    border-radius: 11px;

    overflow: hidden;
}

.table-header {

    min-height: 68px;

    padding: 16px 21px;

    border-bottom: 1px solid var(--border);

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.table-title h2 {

    font-family: "Playfair Display", serif;

    color: var(--primary-dark);

    font-size: 19px;

    font-weight: 600;
}

.table-title p {

    color: var(--muted);

    font-size: 9px;

    margin-top: 3px;
}

.table-count {

    color: var(--primary);

    background: #edf6f0;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 600;
}

.table-wrapper {

    overflow-x: auto;
}

table {

    width: 100%;

    min-width: 900px;

    border-collapse: collapse;
}

thead th {

    padding: 12px 18px;

    background: #f8fbf9;

    border-bottom: 1px solid var(--border);

    text-align: left;

    color: #74847c;

    font-size: 8px;

    font-weight: 600;

    letter-spacing: .9px;

    text-transform: uppercase;
}

tbody td {

    padding: 14px 18px;

    border-bottom: 1px solid #edf2ee;

    font-size: 10px;

    vertical-align: middle;
}

tbody tr:last-child td {

    border-bottom: none;
}

tbody tr:hover td {

    background: #fbfdfb;
}


/* =========================================================
   WELLNESS ITEM
========================================================= */

.wellness-info {

    display: flex;

    align-items: center;

    gap: 11px;
}

.wellness-image {

    width: 52px;

    height: 45px;

    object-fit: cover;

    border-radius: 7px;

    border: 1px solid var(--border);
}

.image-placeholder {

    width: 52px;
    height: 45px;

    border-radius: 7px;

    background: #edf6f0;

    color: var(--primary);

    display: flex;

    align-items: center;

    justify-content: center;
}

.wellness-name {

    color: var(--primary-dark);

    font-weight: 600;

    margin-bottom: 3px;
}

.wellness-description {

    max-width: 300px;

    color: var(--muted);

    font-size: 9px;

    line-height: 1.5;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
}


/* PRICE */

.price {

    color: var(--primary-dark);

    font-weight: 600;

    white-space: nowrap;
}


/* =========================================================
   STATUS
========================================================= */

.status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 8px;

    font-weight: 600;

    text-transform: capitalize;
}

.status::before {

    content: "";

    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: currentColor;
}

.status.available {

    color: var(--success);

    background: var(--success-bg);
}

.status.unavailable {

    color: var(--danger);

    background: var(--danger-bg);
}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.actions {

    display: flex;

    align-items: center;

    gap: 6px;
}

.action-button {

    width: 30px;
    height: 30px;

    border-radius: 6px;

    border: 1px solid var(--border);

    background: white;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 10px;

    transition: .2s ease;
}

.action-button.edit {

    color: var(--primary);
}

.action-button.delete {

    color: var(--danger);
}

.action-button:hover {

    background: #edf6f0;

    border-color: var(--primary-light);
}

.action-button.delete:hover {

    background: var(--danger-bg);

    border-color: #f0c9c9;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-state {

    padding: 70px 20px;

    text-align: center;
}

.empty-icon {

    width: 62px;
    height: 62px;

    border-radius: 50%;

    margin: 0 auto 14px;

    background: #edf6f0;

    color: var(--primary);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;
}

.empty-state h3 {

    font-family: "Playfair Display", serif;

    color: var(--primary-dark);

    font-size: 20px;

    margin-bottom: 6px;
}

.empty-state p {

    color: var(--muted);

    font-size: 9px;

    margin-bottom: 18px;
}


/* =========================================================
   MOBILE OVERLAY
========================================================= */

.sidebar-overlay {

    display: none;

    position: fixed;

    inset: 0;

    background: rgba(18,60,42,.45);

    z-index: 900;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .sidebar {

        transform: translateX(-100%);
    }

    .sidebar.open {

        transform: translateX(0);
    }

    .sidebar-overlay.open {

        display: block;
    }

    .main {

        width: 100%;

        margin-left: 0;
    }

    .menu-toggle {

        display: flex;

        align-items: center;

        justify-content: center;
    }

    .content {

        padding: 25px 20px;
    }

    .topbar {

        padding: 0 20px;
    }
}


@media (max-width: 650px) {

    .page-header {

        align-items: stretch;

        flex-direction: column;
    }

    .page-header h1 {

        font-size: 28px;
    }

    .add-button {

        width: 100%;
    }

    .stats-grid {

        grid-template-columns: 1fr;
    }

    .profile-details {

        display: none;
    }

    .table-header {

        align-items: flex-start;

        gap: 10px;
    }
}

</style>

</head>


<body>


<div class="admin-layout">


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar" id="sidebar">


    <div class="sidebar-brand">

        <div class="brand-icon">

            <i class="fa-solid fa-spa"></i>

        </div>

        <div class="brand-text">

            <h2>
                Triple Guest House
            </h2>

            <span>
                Administration
            </span>

        </div>

    </div>


    <nav class="sidebar-menu">


        <div class="menu-label">
            Main Menu
        </div>


        <a
            href="../dashboard.php"
            class="menu-link"
        >

            <i class="fa-solid fa-chart-line"></i>

            <span>Dashboard</span>

        </a>


        <a
            href="../rooms/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-bed"></i>

            <span>Rooms</span>

        </a>


        <a
            href="../bookings/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-calendar-check"></i>

            <span>Bookings</span>

        </a>


        <a
            href="index.php"
            class="menu-link active"
        >

            <i class="fa-solid fa-spa"></i>

            <span>Sauna & Wellness</span>

        </a>


        <a
            href="../messages/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-envelope"></i>

            <span>Messages</span>

        </a>


        <div
            class="menu-label"
            style="margin-top:22px;"
        >
            System
        </div>


        <a
            href="../settings/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-gear"></i>

            <span>Settings</span>

        </a>


    </nav>


    <div class="sidebar-bottom">

        <a
            href="../logout.php"
            class="menu-link logout-link"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>


</aside>


<div
    class="sidebar-overlay"
    id="sidebarOverlay">
</div>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<!-- =====================================================
     TOPBAR
===================================================== -->

<header class="topbar">


    <div class="topbar-left">


        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Open menu"
        >

            <i class="fa-solid fa-bars"></i>

        </button>


        <div class="breadcrumb">

            Administration
            /
            <strong>Sauna & Wellness</strong>

        </div>


    </div>


    <div class="admin-profile">


        <div class="profile-avatar">

            <i class="fa-solid fa-user"></i>

        </div>


        <div class="profile-details">

            <strong>
                Administrator
            </strong>

            <span>
                Triple Guest House
            </span>

        </div>


    </div>


</header>


<!-- =====================================================
     CONTENT
===================================================== -->

<section class="content">


    <div class="page-header">


        <div>

            <div class="page-kicker">
                Wellness Management
            </div>

            <h1>
                Sauna & Wellness
            </h1>

            <p>
                Manage your sauna, massage and wellness experiences.
            </p>

        </div>


        <a
            href="add.php"
            class="add-button"
        >

            <i class="fa-solid fa-plus"></i>

            Add Wellness

        </a>


    </div>


    <!-- =================================================
         STATISTICS
    ================================================= -->

    <div class="stats-grid">


        <div class="stat-card">

            <div>

                <div class="stat-label">
                    Total Wellness
                </div>

                <div class="stat-value">
                    <?= $totalWellness ?>
                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-spa"></i>

            </div>

        </div>


        <div class="stat-card">

            <div>

                <div class="stat-label">
                    Available
                </div>

                <div class="stat-value">
                    <?= $available ?>
                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-circle-check"></i>

            </div>

        </div>


        <div class="stat-card danger">

            <div>

                <div class="stat-label">
                    Unavailable
                </div>

                <div class="stat-value">
                    <?= $unavailable ?>
                </div>

            </div>


            <div class="stat-icon">

                <i class="fa-solid fa-circle-xmark"></i>

            </div>

        </div>


    </div>


    <!-- =================================================
         WELLNESS TABLE
    ================================================= -->

    <div class="table-card">


        <div class="table-header">


            <div class="table-title">

                <h2>
                    Wellness Experiences
                </h2>

                <p>
                    Sauna, massage and other wellness options
                </p>

            </div>


            <div class="table-count">

                <?= $totalWellness ?>
                <?= $totalWellness == 1
                    ? 'Item'
                    : 'Items'
                ?>

            </div>


        </div>


        <?php if ($totalWellness > 0): ?>


        <div class="table-wrapper">

            <table>


                <thead>

                    <tr>

                        <th>
                            Wellness
                        </th>

                        <th>
                            Description
                        </th>

                        <th>
                            Price
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Created
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php foreach ($wellness as $item): ?>


                    <tr>


                        <!-- WELLNESS -->

                        <td>

                            <div class="wellness-info">


                                <?php if (!empty($item['image'])): ?>

                                    <img
                                        src="../../images/wellness/<?= htmlspecialchars($item['image']) ?>"
                                        alt="<?= htmlspecialchars($item['title']) ?>"
                                        class="wellness-image"
                                    >

                                <?php else: ?>

                                    <div class="image-placeholder">

                                        <i class="fa-solid fa-spa"></i>

                                    </div>

                                <?php endif; ?>


                                <div>

                                    <div class="wellness-name">

                                        <?= htmlspecialchars(
                                            $item['title']
                                        ) ?>

                                    </div>

                                    <div
                                        style="
                                        color:#87958e;
                                        font-size:8px;
                                        "
                                    >
                                        Wellness Experience
                                    </div>

                                </div>


                            </div>

                        </td>


                        <!-- DESCRIPTION -->

                        <td>

                            <div class="wellness-description">

                                <?= htmlspecialchars(
                                    $item['description']
                                    ?: 'No description provided.'
                                ) ?>

                            </div>

                        </td>


                        <!-- PRICE -->

                        <td>

                            <span class="price">

                                <?= number_format(
                                    (float)$item['price']
                                ) ?>

                                RWF

                            </span>

                        </td>


                        <!-- STATUS -->

                        <td>

                            <span
                                class="status <?= htmlspecialchars(
                                    $item['status']
                                ) ?>"
                            >

                                <?= htmlspecialchars(
                                    $item['status']
                                ) ?>

                            </span>

                        </td>


                        <!-- CREATED -->

                        <td>

                            <?php

                            if (!empty($item['created_at'])) {

                                echo date(
                                    'd M Y',
                                    strtotime(
                                        $item['created_at']
                                    )
                                );

                            } else {

                                echo '—';

                            }

                            ?>

                        </td>


                        <!-- ACTIONS -->

                        <td>

                            <div class="actions">


                                <a
                                    href="edit.php?id=<?= (int)$item['id'] ?>"
                                    class="action-button edit"
                                    title="Edit Wellness"
                                >

                                    <i class="fa-solid fa-pen"></i>

                                </a>


                                <a
                                    href="delete.php?id=<?= (int)$item['id'] ?>"
                                    class="action-button delete"
                                    title="Delete Wellness"
                                    onclick="
                                    return confirm(
                                    'Are you sure you want to delete this wellness item?'
                                    );
                                    "
                                >

                                    <i class="fa-solid fa-trash"></i>

                                </a>


                            </div>

                        </td>


                    </tr>


                <?php endforeach; ?>


                </tbody>


            </table>

        </div>


        <?php else: ?>


        <div class="empty-state">


            <div class="empty-icon">

                <i class="fa-solid fa-spa"></i>

            </div>


            <h3>
                No Wellness Experiences
            </h3>


            <p>
                Add your first sauna or wellness experience.
            </p>


            <a
                href="add.php"
                class="add-button"
            >

                <i class="fa-solid fa-plus"></i>

                Add Wellness

            </a>


        </div>


        <?php endif; ?>


    </div>


</section>


</main>


</div>


<script>

/* =========================================================
   MOBILE SIDEBAR
========================================================= */

const menuToggle =
    document.getElementById("menuToggle");

const sidebar =
    document.getElementById("sidebar");

const overlay =
    document.getElementById("sidebarOverlay");


menuToggle.addEventListener(
    "click",
    function () {

        sidebar.classList.toggle("open");

        overlay.classList.toggle("open");

    }
);


overlay.addEventListener(
    "click",
    function () {

        sidebar.classList.remove("open");

        overlay.classList.remove("open");

    }
);

</script>


</body>

</html>
```
