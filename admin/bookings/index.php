
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../includes/db.php";

/* =====================================================
   FETCH BOOKINGS
===================================================== */

$sql = "
    SELECT
        b.id,
        b.guest_name,
        b.guest_phone,
        b.guest_email,
        b.check_in,
        b.check_out,
        b.adults,
        b.children,
        b.room_id,
        b.special_request,
        b.status,
        b.total_amount,
        b.created_at,
        r.room_name
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Database error: " . $conn->error);
}

$bookings = [];

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

/* =====================================================
   STATS
===================================================== */

$totalBookings = count($bookings);
$pending = 0;
$confirmed = 0;
$completed = 0;
$cancelled = 0;
$totalRevenue = 0;

foreach ($bookings as $booking) {

    $status = strtolower(trim($booking['status'] ?? ''));

    if ($status === 'pending') {
        $pending++;
    } elseif ($status === 'confirmed') {
        $confirmed++;
    } elseif ($status === 'completed') {
        $completed++;
    } elseif ($status === 'cancelled' || $status === 'canceled') {
        $cancelled++;
    }

    $totalRevenue += (float)($booking['total_amount'] ?? 0);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bookings | Triple Guest House</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
    rel="stylesheet"
>

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<style>

/* =====================================================
   ROOT
===================================================== */

:root {
    --green-dark: #09271b;
    --green: #245c42;
    --green-light: #e9f1ec;

    --cream: #f7f5ef;
    --white: #ffffff;

    --gold: #b5965a;
    --gold-light: #f4eee2;

    --text: #26372e;
    --muted: #7c8881;

    --border: #e7e9e5;

    --danger: #a34b4b;
}


/* =====================================================
   RESET
===================================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: var(--cream);

    color: var(--text);

    font-family: "DM Sans", sans-serif;

    font-size: 14px;
}

a {
    text-decoration: none;
    color: inherit;
}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {
    position: fixed;

    top: 0;
    left: 0;

    width: 250px;
    height: 100vh;

    background: var(--green-dark);

    color: #fff;

    z-index: 1000;

    display: flex;
    flex-direction: column;
}

.logo-area {
    height: 88px;

    padding: 22px 28px;

    display: flex;

    align-items: center;

    border-bottom:
        1px solid rgba(255,255,255,.07);
}

.logo-area img {
    width: 145px;
    height: auto;

    max-height: 52px;

    object-fit: contain;
}

.menu-label {
    padding: 28px 27px 12px;

    color: #7f9588;

    font-size: 10px;

    letter-spacing: 1.8px;

    text-transform: uppercase;
}

.menu {
    padding: 0 13px;
}

.menu a {
    display: flex;

    align-items: center;

    gap: 14px;

    height: 47px;

    padding: 0 15px;

    margin-bottom: 4px;

    border-radius: 7px;

    color: #b7c6bd;

    font-size: 12px;

    transition: .25s ease;
}

.menu a i {
    width: 18px;

    text-align: center;

    font-size: 13px;
}

.menu a:hover {
    color: #fff;

    background: rgba(255,255,255,.06);
}

.menu a.active {
    background: #2d684b;

    color: #fff;
}

.menu a.active i {
    color: #d8bd7e;
}


/* =====================================================
   MAIN
===================================================== */

.main {
    margin-left: 250px;

    min-height: 100vh;
}


/* =====================================================
   TOPBAR
===================================================== */

.topbar {
    height: 76px;

    background: rgba(255,255,255,.95);

    border-bottom:
        1px solid var(--border);

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 42px;

    position: sticky;

    top: 0;

    z-index: 100;
}

.topbar-left {
    display: flex;

    align-items: center;

    gap: 12px;
}

.topbar-left span {
    color: #a1aaa4;

    font-size: 12px;
}

.topbar-left strong {
    color: var(--green-dark);

    font-size: 12px;
}

.topbar-right {
    display: flex;

    align-items: center;

    gap: 13px;
}

.user-avatar {
    width: 36px;
    height: 36px;

    border-radius: 50%;

    background: var(--green-light);

    color: var(--green);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 12px;
}

.user-name {
    font-size: 12px;

    font-weight: 600;

    color: #35473d;
}


/* =====================================================
   CONTENT
===================================================== */

.content {
    padding: 42px;
}


/* =====================================================
   PAGE INTRO
===================================================== */

.page-intro {
    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    margin-bottom: 34px;
}

.eyebrow {
    color: var(--gold);

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 2px;

    text-transform: uppercase;

    margin-bottom: 8px;
}

.page-intro h1 {
    font-family: "Playfair Display", serif;

    font-size: 38px;

    line-height: 1.15;

    color: var(--green-dark);

    font-weight: 600;
}

.page-intro p {
    color: var(--muted);

    margin-top: 8px;

    font-size: 13px;
}

.refresh-btn {
    height: 40px;

    padding: 0 16px;

    border: 1px solid var(--border);

    background: #fff;

    color: var(--green);

    border-radius: 5px;

    display: flex;

    align-items: center;

    gap: 8px;

    font-size: 11px;

    font-weight: 600;

    transition: .2s;
}

.refresh-btn:hover {
    border-color: #cad6ce;

    background: #fafcfb;
}


/* =====================================================
   STAT CARDS
===================================================== */

.stats {
    display: grid;

    grid-template-columns:
        repeat(5, 1fr);

    gap: 14px;

    margin-bottom: 30px;
}

.stat {
    background: #fff;

    border: 1px solid var(--border);

    padding: 19px 20px;

    min-height: 112px;

    position: relative;

    overflow: hidden;
}

.stat::after {
    content: "";

    position: absolute;

    width: 45px;
    height: 45px;

    border-radius: 50%;

    right: -12px;
    bottom: -12px;

    background: var(--green-light);

    opacity: .8;
}

.stat-top {
    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 13px;
}

.stat-icon {
    width: 29px;
    height: 29px;

    border-radius: 5px;

    background: var(--green-light);

    color: var(--green);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 11px;
}

.stat:nth-child(2) .stat-icon {
    background: #f7f0df;

    color: #9a7838;
}

.stat:nth-child(3) .stat-icon {
    background: #e7f1eb;

    color: #286847;
}

.stat:nth-child(4) .stat-icon {
    background: #edf0f3;

    color: #586b76;
}

.stat:nth-child(5) .stat-icon {
    background: #f6eaea;

    color: var(--danger);
}

.stat-label {
    color: #8a958f;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 1px;

    font-weight: 600;
}

.stat-number {
    color: var(--green-dark);

    font-size: 25px;

    font-weight: 600;

    line-height: 1;
}


/* =====================================================
   REVENUE STRIP
===================================================== */

.revenue-strip {
    background: var(--green-dark);

    color: #fff;

    min-height: 82px;

    padding: 18px 24px;

    margin-bottom: 28px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.revenue-label {
    color: #a9baaf;

    font-size: 10px;

    letter-spacing: 1.2px;

    text-transform: uppercase;

    margin-bottom: 5px;
}

.revenue-value {
    font-family: "Playfair Display", serif;

    font-size: 24px;
}

.revenue-right {
    color: #bda46c;

    font-size: 11px;

    display: flex;

    align-items: center;

    gap: 8px;
}


/* =====================================================
   BOOKING CARD
===================================================== */

.booking-card {
    background: #fff;

    border: 1px solid var(--border);

    overflow: hidden;
}

.booking-head {
    min-height: 82px;

    padding: 20px 25px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom: 1px solid var(--border);
}

.booking-title h2 {
    font-family: "Playfair Display", serif;

    color: var(--green-dark);

    font-size: 22px;

    font-weight: 600;
}

.booking-title p {
    color: var(--muted);

    font-size: 11px;

    margin-top: 4px;
}

.booking-count {
    color: var(--green);

    background: var(--green-light);

    padding: 7px 11px;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 600;
}


/* =====================================================
   TABLE
===================================================== */

.table-scroll {
    overflow-x: auto;
}

table {
    width: 100%;

    border-collapse: collapse;

    min-width: 1000px;
}

thead {
    background: #fbfcfa;
}

th {
    padding: 13px 20px;

    text-align: left;

    color: #89948e;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 1px;

    font-weight: 700;

    border-bottom:
        1px solid var(--border);
}

td {
    padding: 17px 20px;

    border-bottom:
        1px solid #eff1ee;

    vertical-align: middle;

    font-size: 11px;
}

tbody tr {
    transition: background .2s;
}

tbody tr:hover {
    background: #fcfdfc;
}

tbody tr:last-child td {
    border-bottom: none;
}


/* =====================================================
   ID
===================================================== */

.booking-id {
    color: #9aa39e;

    font-size: 10px;

    font-weight: 600;
}


/* =====================================================
   GUEST
===================================================== */

.guest {
    display: flex;

    align-items: center;

    gap: 12px;

    min-width: 190px;
}

.guest-avatar {
    width: 39px;
    height: 39px;

    flex-shrink: 0;

    border-radius: 50%;

    background: #edf3ef;

    color: var(--green);

    display: flex;

    align-items: center;
    justify-content: center;

    font-family: "Playfair Display", serif;

    font-size: 14px;

    font-weight: 600;
}

.guest-name {
    color: #293d32;

    font-weight: 600;

    font-size: 12px;

    margin-bottom: 3px;
}

.guest-email {
    color: #969f9a;

    font-size: 9px;
}


/* =====================================================
   ROOM
===================================================== */

.room {
    color: #40564a;

    font-weight: 600;

    font-size: 11px;
}

.room-number {
    color: #9ba49f;

    font-size: 9px;

    margin-top: 3px;
}


/* =====================================================
   DATE
===================================================== */

.date-main {
    color: #405248;

    font-weight: 600;

    font-size: 10px;
}

.date-sub {
    color: #a0a8a3;

    font-size: 9px;

    margin-top: 2px;
}


/* =====================================================
   GUEST COUNT
===================================================== */

.people {
    display: flex;

    align-items: center;

    gap: 6px;

    color: #56645d;

    font-size: 10px;
}

.people i {
    color: #9ba7a0;

    font-size: 10px;
}


/* =====================================================
   AMOUNT
===================================================== */

.amount {
    color: var(--green-dark);

    font-weight: 700;

    font-size: 11px;

    white-space: nowrap;
}

.currency {
    color: #a1aaa5;

    font-size: 8px;

    margin-left: 2px;
}


/* =====================================================
   STATUS
===================================================== */

.status {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 600;

    white-space: nowrap;
}

.status::before {
    content: "";

    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: currentColor;
}

.status.pending {
    background: #f8f0dd;

    color: #997331;
}

.status.confirmed {
    background: #e7f2eb;

    color: #34744f;
}

.status.completed {
    background: #e9eef2;

    color: #58707c;
}

.status.cancelled,
.status.canceled {
    background: #f7e9e9;

    color: #a04b4b;
}


/* =====================================================
   ACTIONS
===================================================== */

.actions {
    display: flex;

    align-items: center;

    gap: 5px;
}

.action {
    width: 31px;
    height: 31px;

    border: 1px solid var(--border);

    display: flex;

    align-items: center;
    justify-content: center;

    color: #68766e;

    background: #fff;

    border-radius: 4px;

    font-size: 10px;

    transition: .2s;
}

.action:hover {
    border-color: #bdcbc2;

    color: var(--green);

    background: #f8faf8;
}

.action.delete:hover {
    color: var(--danger);

    border-color: #e2caca;

    background: #fdf8f8;
}


/* =====================================================
   EMPTY
===================================================== */

.empty {
    text-align: center;

    padding: 80px 20px;

    color: #8b9690;
}

.empty-icon {
    width: 58px;
    height: 58px;

    border-radius: 50%;

    margin: 0 auto 18px;

    background: var(--green-light);

    color: var(--green);

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 20px;
}

.empty h3 {
    color: var(--green-dark);

    font-family: "Playfair Display", serif;

    font-size: 20px;

    margin-bottom: 6px;
}

.empty p {
    font-size: 11px;
}


/* =====================================================
   MOBILE MENU BUTTON
===================================================== */

.mobile-menu {
    display: none;

    width: 37px;
    height: 37px;

    border: 1px solid var(--border);

    background: #fff;

    color: var(--green-dark);

    border-radius: 5px;

    align-items: center;
    justify-content: center;

    cursor: pointer;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1200px) {

    .stats {
        grid-template-columns:
            repeat(3, 1fr);
    }

}


@media (max-width: 900px) {

    .sidebar {
        transform: translateX(-100%);

        transition: transform .3s ease;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main {
        margin-left: 0;
    }

    .mobile-menu {
        display: flex;
    }

    .topbar {
        padding: 0 20px;
    }

    .content {
        padding: 30px 20px;
    }

}


@media (max-width: 650px) {

    .content {
        padding: 25px 15px;
    }

    .page-intro {
        align-items: flex-start;

        gap: 18px;

        flex-direction: column;
    }

    .page-intro h1 {
        font-size: 31px;
    }

    .stats {
        grid-template-columns:
            repeat(2, 1fr);
    }

    .revenue-strip {
        align-items: flex-start;

        flex-direction: column;

        gap: 10px;
    }

    .user-name {
        display: none;
    }

}


@media (max-width: 430px) {

    .stats {
        grid-template-columns: 1fr;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar" id="sidebar">

    <div class="logo-area">

        <img
            src="../../images/logo.jpeg"
            alt="Triple Guest House"
        >

    </div>


    <div class="menu-label">
        Main Menu
    </div>


    <nav class="menu">

        <a href="../dashboard.php">

            <i class="fa-solid fa-chart-pie"></i>

            <span>Dashboard</span>

        </a>


        <a href="../rooms/index.php">

            <i class="fa-solid fa-bed"></i>

            <span>Rooms</span>

        </a>


        <a href="../services/index.php">

            <i class="fa-solid fa-spa"></i>

            <span>Services</span>

        </a>


        <a
            href="index.php"
            class="active"
        >

            <i class="fa-solid fa-calendar-check"></i>

            <span>Bookings</span>

        </a>


        <a href="../gallery/index.php">

            <i class="fa-regular fa-images"></i>

            <span>Gallery</span>

        </a>


        <a href="../messages/index.php">

            <i class="fa-regular fa-envelope"></i>

            <span>Messages</span>

        </a>


        <a href="../settings.php">

            <i class="fa-solid fa-sliders"></i>

            <span>Settings</span>

        </a>


        <a href="../logout.php">

            <i class="fa-solid fa-arrow-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </nav>

</aside>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<header class="topbar">


    <div class="topbar-left">

        <button
            class="mobile-menu"
            onclick="toggleSidebar()"
            aria-label="Open menu"
        >

            <i class="fa-solid fa-bars"></i>

        </button>

        <span>Admin</span>

        <span>/</span>

        <strong>Bookings</strong>

    </div>


    <div class="topbar-right">

        <div class="user-avatar">

            <i class="fa-regular fa-user"></i>

        </div>

        <span class="user-name">
            Administrator
        </span>

    </div>

</header>



<section class="content">


    <!-- =================================================
         INTRO
    ================================================= -->

    <div class="page-intro">

        <div>

            <div class="eyebrow">
                Reservations
            </div>

            <h1>
                Guest Bookings
            </h1>

            <p>
                Keep track of reservations, guests and stays.
            </p>

        </div>


        <a
            href="index.php"
            class="refresh-btn"
        >

            <i class="fa-solid fa-rotate-right"></i>

            Refresh

        </a>

    </div>



    <!-- =================================================
         STATS
    ================================================= -->

    <div class="stats">


        <div class="stat">

            <div class="stat-top">

                <span class="stat-label">
                    Total
                </span>

                <div class="stat-icon">
                    <i class="fa-regular fa-calendar"></i>
                </div>

            </div>

            <div class="stat-number">
                <?= $totalBookings ?>
            </div>

        </div>


        <div class="stat">

            <div class="stat-top">

                <span class="stat-label">
                    Pending
                </span>

                <div class="stat-icon">
                    <i class="fa-regular fa-clock"></i>
                </div>

            </div>

            <div class="stat-number">
                <?= $pending ?>
            </div>

        </div>


        <div class="stat">

            <div class="stat-top">

                <span class="stat-label">
                    Confirmed
                </span>

                <div class="stat-icon">
                    <i class="fa-solid fa-check"></i>
                </div>

            </div>

            <div class="stat-number">
                <?= $confirmed ?>
            </div>

        </div>


        <div class="stat">

            <div class="stat-top">

                <span class="stat-label">
                    Completed
                </span>

                <div class="stat-icon">
                    <i class="fa-solid fa-flag-checkered"></i>
                </div>

            </div>

            <div class="stat-number">
                <?= $completed ?>
            </div>

        </div>


        <div class="stat">

            <div class="stat-top">

                <span class="stat-label">
                    Cancelled
                </span>

                <div class="stat-icon">
                    <i class="fa-solid fa-xmark"></i>
                </div>

            </div>

            <div class="stat-number">
                <?= $cancelled ?>
            </div>

        </div>


    </div>



    <!-- =================================================
         REVENUE
    ================================================= -->

    <div class="revenue-strip">

        <div>

            <div class="revenue-label">
                Booking Value
            </div>

            <div class="revenue-value">

                <?= number_format($totalRevenue) ?>

                <small style="
                    font-family:'DM Sans';
                    font-size:10px;
                    color:#9cad9f;
                ">
                    RWF
                </small>

            </div>

        </div>


        <div class="revenue-right">

            <i class="fa-solid fa-chart-line"></i>

            Total value of recorded reservations

        </div>

    </div>



    <!-- =================================================
         BOOKINGS
    ================================================= -->

    <div class="booking-card">


        <div class="booking-head">

            <div class="booking-title">

                <h2>
                    Recent Reservations
                </h2>

                <p>
                    All reservations recorded in the system.
                </p>

            </div>


            <div class="booking-count">

                <?= $totalBookings ?>

                <?= $totalBookings === 1
                    ? 'Booking'
                    : 'Bookings'
                ?>

            </div>

        </div>



        <?php if (count($bookings) > 0): ?>


            <div class="table-scroll">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Ref
                            </th>

                            <th>
                                Guest
                            </th>

                            <th>
                                Room
                            </th>

                            <th>
                                Stay
                            </th>

                            <th>
                                Guests
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach ($bookings as $booking): ?>


                        <?php

                        $guestName =
                            trim(
                                $booking['guest_name']
                                ?? 'Guest'
                            );

                        $initial =
                            strtoupper(
                                substr(
                                    $guestName,
                                    0,
                                    1
                                )
                            );

                        $status =
                            strtolower(
                                trim(
                                    $booking['status']
                                    ?? 'pending'
                                )
                            );

                        $adults =
                            (int)(
                                $booking['adults']
                                ?? 0
                            );

                        $children =
                            (int)(
                                $booking['children']
                                ?? 0
                            );

                        ?>


                        <tr>


                            <!-- REF -->

                            <td>

                                <span class="booking-id">

                                    #
                                    <?= str_pad(
                                        $booking['id'],
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>

                                </span>

                            </td>


                            <!-- GUEST -->

                            <td>

                                <div class="guest">


                                    <div class="guest-avatar">

                                        <?= htmlspecialchars(
                                            $initial
                                        ) ?>

                                    </div>


                                    <div>

                                        <div class="guest-name">

                                            <?= htmlspecialchars(
                                                $guestName
                                            ) ?>

                                        </div>


                                        <?php if (
                                            !empty(
                                                $booking['guest_email']
                                            )
                                        ): ?>

                                            <div class="guest-email">

                                                <?= htmlspecialchars(
                                                    $booking['guest_email']
                                                ) ?>

                                            </div>

                                        <?php endif; ?>


                                    </div>

                                </div>

                            </td>


                            <!-- ROOM -->

                            <td>

                                <div class="room">

                                    <?= htmlspecialchars(
                                        $booking['room_name']
                                        ?? 'Unassigned'
                                    ) ?>

                                </div>


                                <div class="room-number">

                                    Room ID:
                                    <?= (int)(
                                        $booking['room_id']
                                        ?? 0
                                    ) ?>

                                </div>

                            </td>


                            <!-- STAY -->

                            <td>

                                <div class="date-main">

                                    <?php
                                    if (!empty($booking['check_in'])) {
                                        echo date(
                                            'd M Y',
                                            strtotime(
                                                $booking['check_in']
                                            )
                                        );
                                    } else {
                                        echo '-';
                                    }
                                    ?>

                                </div>


                                <div class="date-sub">

                                    to

                                    <?php
                                    if (!empty($booking['check_out'])) {
                                        echo ' ' . date(
                                            'd M Y',
                                            strtotime(
                                                $booking['check_out']
                                            )
                                        );
                                    } else {
                                        echo ' -';
                                    }
                                    ?>

                                </div>

                            </td>


                            <!-- GUESTS -->

                            <td>

                                <div class="people">

                                    <i class="fa-solid fa-users"></i>

                                    <?= $adults ?>

                                    adult<?= $adults === 1 ? '' : 's' ?>

                                    <?php if ($children > 0): ?>

                                        ·

                                        <?= $children ?>

                                        child<?= $children === 1 ? '' : 'ren' ?>

                                    <?php endif; ?>

                                </div>

                            </td>


                            <!-- AMOUNT -->

                            <td>

                                <div class="amount">

                                    <?= number_format(
                                        (float)(
                                            $booking['total_amount']
                                            ?? 0
                                        )
                                    ) ?>

                                    <span class="currency">
                                        RWF
                                    </span>

                                </div>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span
                                    class="status <?= htmlspecialchars($status) ?>"
                                >

                                    <?= htmlspecialchars(
                                        ucfirst($status)
                                    ) ?>

                                </span>

                            </td>


                            <!-- ACTIONS -->

                            <td>

                                <div class="actions">


                                    <a
                                        href="view.php?id=<?= (int)$booking['id'] ?>"
                                        class="action"
                                        title="View booking"
                                    >

                                        <i class="fa-regular fa-eye"></i>

                                    </a>


                                    <a
                                        href="edit.php?id=<?= (int)$booking['id'] ?>"
                                        class="action"
                                        title="Edit booking"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <a
                                        href="delete.php?id=<?= (int)$booking['id'] ?>"
                                        class="action delete"
                                        title="Delete booking"
                                        onclick="return confirm('Delete this booking?');"
                                    >

                                        <i class="fa-regular fa-trash-can"></i>

                                    </a>


                                </div>

                            </td>


                        </tr>


                    <?php endforeach; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="empty">

                <div class="empty-icon">

                    <i class="fa-regular fa-calendar-xmark"></i>

                </div>

                <h3>
                    No reservations yet
                </h3>

                <p>
                    New guest bookings will appear here.
                </p>

            </div>


        <?php endif; ?>


    </div>


</section>

</main>


<script>

function toggleSidebar() {

    const sidebar =
        document.getElementById("sidebar");

    sidebar.classList.toggle("open");

}

</script>


</body>

</html>
```
