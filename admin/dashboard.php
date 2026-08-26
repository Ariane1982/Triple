<?php
session_start();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
| Your db.php uses $conn (mysqli), NOT $pdo.
*/
require_once "../includes/db.php";


/*
|--------------------------------------------------------------------------
| ADMIN SESSION
|--------------------------------------------------------------------------
*/
if (
    !isset($_SESSION['admin_id']) &&
    !isset($_SESSION['admin_logged_in']) &&
    !isset($_SESSION['user_id'])
) {
    header("Location: login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

function getCount($conn, $table)
{
    $allowed = [
        "rooms",
        "services",
        "bookings",
        "booking_services",
        "gallery",
        "contact_messages",
        "settings",
        "users"
    ];

    if (!in_array($table, $allowed)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");

    if ($result) {
        $row = $result->fetch_assoc();
        return (int)$row['total'];
    }

    return 0;
}


function getValue($row, $keys, $default = "—")
{
    foreach ($keys as $key) {
        if (isset($row[$key]) && $row[$key] !== "") {
            return $row[$key];
        }
    }

    return $default;
}


function formatMoney($amount)
{
    return number_format((float)$amount) . " RWF";
}


/*
|--------------------------------------------------------------------------
| DASHBOARD COUNTS
|--------------------------------------------------------------------------
*/

$roomsCount       = getCount($conn, "rooms");
$servicesCount    = getCount($conn, "services");
$bookingsCount    = getCount($conn, "bookings");
$galleryCount     = getCount($conn, "gallery");
$messagesCount    = getCount($conn, "contact_messages");
$usersCount       = getCount($conn, "users");


/*
|--------------------------------------------------------------------------
| BOOKING STATUS COUNTS
|--------------------------------------------------------------------------
*/

$pendingBookings = 0;
$confirmedBookings = 0;
$completedBookings = 0;
$cancelledBookings = 0;

$statusQuery = $conn->query("
    SELECT booking_status, COUNT(*) AS total
    FROM bookings
    GROUP BY booking_status
");

if ($statusQuery) {

    while ($status = $statusQuery->fetch_assoc()) {

        $statusName = strtolower(
            trim($status['booking_status'])
        );

        if ($statusName === "pending") {
            $pendingBookings = $status['total'];
        }

        if ($statusName === "confirmed") {
            $confirmedBookings = $status['total'];
        }

        if ($statusName === "completed") {
            $completedBookings = $status['total'];
        }

        if ($statusName === "cancelled") {
            $cancelledBookings = $status['total'];
        }
    }
}


/*
|--------------------------------------------------------------------------
| RECENT BOOKINGS
|--------------------------------------------------------------------------
*/

$recentBookings = [];

$bookingQuery = $conn->query("
    SELECT *
    FROM bookings
    ORDER BY id DESC
    LIMIT 7
");

if ($bookingQuery) {

    while ($row = $bookingQuery->fetch_assoc()) {
        $recentBookings[] = $row;
    }
}


/*
|--------------------------------------------------------------------------
| RECENT MESSAGES
|--------------------------------------------------------------------------
*/

$recentMessages = [];

$messageQuery = $conn->query("
    SELECT *
    FROM contact_messages
    ORDER BY id DESC
    LIMIT 5
");

if ($messageQuery) {

    while ($row = $messageQuery->fetch_assoc()) {
        $recentMessages[] = $row;
    }
}


/*
|--------------------------------------------------------------------------
| ADMIN NAME
|--------------------------------------------------------------------------
*/

$adminName = "Administrator";

if (isset($_SESSION['admin_username'])) {
    $adminName = $_SESSION['admin_username'];
} elseif (isset($_SESSION['username'])) {
    $adminName = $_SESSION['username'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Triple Guest House</title>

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
            background: #f5f8f6;
            color: #26372e;
        }

        a {
            text-decoration: none;
        }

        /* =====================================================
           LAYOUT
        ===================================================== */

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
            width: 255px;
            background: #123c2a;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            padding: 25px 18px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: #fff;
            padding: 5px;
        }

        .brand-text h2 {
            font-family: "Playfair Display", serif;
            font-size: 18px;
        }

        .brand-text span {
            color: #bde3cc;
            font-size: 8px;
            letter-spacing: 1.5px;
        }


        /* =====================================================
           NAVIGATION
        ===================================================== */

        .sidebar-title {
            color: #8ea99a;
            font-size: 8px;
            letter-spacing: 2px;
            margin: 28px 12px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c9d8d0;
            padding: 12px 13px;
            margin-bottom: 4px;
            font-size: 11px;
            transition: .3s;
            border-radius: 4px;
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2f8055;
            color: #fff;
        }

        .logout-link {
            margin-top: 25px !important;
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 20px !important;
            border-radius: 0 !important;
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            margin-left: 255px;
            width: calc(100% - 255px);
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {
            height: 75px;
            background: #fff;
            border-bottom: 1px solid #e4ece7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar-left h1 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 27px;
        }

        .topbar-left p {
            color: #819087;
            font-size: 9px;
            margin-top: 2px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            background: #eaf5ee;
            color: #2f8055;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .admin-profile strong {
            display: block;
            color: #123c2a;
            font-size: 11px;
        }

        .admin-profile span {
            color: #89978f;
            font-size: 8px;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .content {
            padding: 35px;
        }


        /* =====================================================
           WELCOME
        ===================================================== */

        .welcome {
            background:
                linear-gradient(
                    120deg,
                    rgba(18,60,42,.96),
                    rgba(47,128,85,.88)
                ),
                url("../images/a.webp") center/cover;

            padding: 30px 35px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .welcome small {
            color: #bde3cc;
            font-size: 8px;
            letter-spacing: 3px;
        }

        .welcome h2 {
            font-family: "Playfair Display", serif;
            font-size: 29px;
            margin: 7px 0;
        }

        .welcome p {
            color: #dce8e1;
            font-size: 10px;
        }

        .view-site {
            background: #fff;
            color: #123c2a;
            padding: 12px 18px;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
        }


        /* =====================================================
           STAT CARDS
        ===================================================== */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 22px;
            border: 1px solid #e7eee9;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(18,60,42,.08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: #eaf5ee;
            color: #2f8055;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .stat-card h3 {
            color: #123c2a;
            font-size: 24px;
        }

        .stat-card p {
            color: #89958e;
            font-size: 9px;
            margin-top: 2px;
        }


        /* =====================================================
           QUICK ACTIONS
        ===================================================== */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 23px;
        }

        .section-heading a {
            color: #2f8055;
            font-size: 9px;
            font-weight: 600;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 35px;
        }

        .quick-action {
            background: #fff;
            border: 1px solid #e5ede8;
            padding: 20px 12px;
            text-align: center;
            color: #123c2a;
            transition: .3s;
        }

        .quick-action:hover {
            border-color: #2f8055;
            transform: translateY(-2px);
        }

        .quick-action i {
            color: #2f8055;
            font-size: 18px;
            margin-bottom: 9px;
        }

        .quick-action span {
            display: block;
            font-size: 9px;
            font-weight: 600;
        }


        /* =====================================================
           TWO COLUMN
        ===================================================== */

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 25px;
        }

        .panel {
            background: #fff;
            border: 1px solid #e5ede8;
        }

        .panel-header {
            padding: 20px 22px;
            border-bottom: 1px solid #e7eee9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-header h3 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 19px;
        }

        .panel-header a {
            color: #2f8055;
            font-size: 8px;
            font-weight: 600;
        }


        /* =====================================================
           BOOKING TABLE
        ===================================================== */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f7faf8;
            color: #738179;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .8px;
            padding: 13px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
            border-top: 1px solid #edf1ee;
            font-size: 9px;
            color: #506057;
            white-space: nowrap;
        }

        td strong {
            color: #123c2a;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            font-size: 7px;
            font-weight: 600;
            text-transform: uppercase;
            border-radius: 20px;
        }

        .status.pending {
            background: #fff6df;
            color: #a77b17;
        }

        .status.confirmed {
            background: #e8f6ed;
            color: #2f8055;
        }

        .status.completed {
            background: #e7f0f7;
            color: #39739c;
        }

        .status.cancelled {
            background: #fbe9e9;
            color: #b65353;
        }


        /* =====================================================
           STATUS PANEL
        ===================================================== */

        .booking-status {
            padding: 22px;
        }

        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #edf1ee;
        }

        .status-item:last-child {
            border-bottom: 0;
        }

        .status-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 10px;
            color: #506057;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #2f8055;
        }

        .status-dot.pending {
            background: #d6a52d;
        }

        .status-dot.confirmed {
            background: #2f8055;
        }

        .status-dot.completed {
            background: #39739c;
        }

        .status-dot.cancelled {
            background: #b65353;
        }

        .status-number {
            font-weight: 600;
            color: #123c2a;
        }


        /* =====================================================
           MESSAGES
        ===================================================== */

        .messages {
            margin-top: 25px;
        }

        .message-item {
            padding: 15px 22px;
            border-bottom: 1px solid #edf1ee;
        }

        .message-item:last-child {
            border-bottom: 0;
        }

        .message-item strong {
            display: block;
            color: #123c2a;
            font-size: 10px;
        }

        .message-item p {
            color: #7d8a83;
            font-size: 8px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #8b9891;
            font-size: 9px;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .admin-footer {
            padding: 25px 35px;
            text-align: center;
            color: #8b9891;
            font-size: 8px;
        }


        /* =====================================================
           MOBILE
        ===================================================== */

        .mobile-menu {
            display: none;
        }

        @media(max-width: 1150px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: repeat(3, 1fr);
            }

        }


        @media(max-width: 900px) {

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

        }


        @media(max-width: 700px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .admin-layout {
                display: block;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 20px 15px;
            }

            .welcome {
                display: block;
            }

            .view-site {
                display: inline-block;
                margin-top: 18px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }

        }


        @media(max-width: 450px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }

            .admin-profile > div {
                display: none;
            }

        }

    </style>

</head>


<body>


<div class="admin-layout">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <aside class="sidebar">

        <div class="brand">

            <img
                src="../images/logo.jpeg"
                alt="Triple Guest House">

            <div class="brand-text">

                <h2>Triple</h2>

                <span>GUEST HOUSE</span>

            </div>

        </div>


        <div class="sidebar-title">
            MAIN
        </div>


        <a href="dashboard.php"
           class="active">

            <i class="fa-solid fa-chart-line"></i>

            Dashboard

        </a>


        <a href="bookings/index.php">

            <i class="fa-solid fa-calendar-check"></i>

            Bookings

        </a>


        <div class="sidebar-title">
            MANAGEMENT
        </div>


        <a href="rooms/index.php">

            <i class="fa-solid fa-bed"></i>

            Rooms

        </a>
<a href="wellness/index.php" class="sidebar-link">
    <i class="fa-solid fa-spa"></i>
    <span>Sauna & Wellness</span>
</a>

        <a href="services.php">

            <i class="fa-solid fa-spa"></i>

            Services

        </a>


        <a href="gallery/index.php">

            <i class="fa-solid fa-images"></i>

            Gallery

        </a>


        <a href="contact/index.php">

            <i class="fa-solid fa-envelope"></i>

            Messages

        </a>


        <div class="sidebar-title">
            SYSTEM
        </div>


        <a href="settings.php">

            <i class="fa-solid fa-gear"></i>

            Settings

        </a>


        <a href="users.php">

            <i class="fa-solid fa-users"></i>

            Admin Users

        </a>


        <a href="../index.php"
           target="_blank">

            <i class="fa-solid fa-globe"></i>

            View Website

        </a>


        <a href="logout.php"
           class="logout-link">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </aside>



    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <h1>
                    Dashboard
                </h1>

                <p>
                    Manage Triple Guest House
                </p>

            </div>


            <div class="admin-profile">

                <div class="admin-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <strong>
                        <?php echo htmlspecialchars($adminName); ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </header>



        <!-- CONTENT -->

        <section class="content">


            <!-- =================================================
                 WELCOME
            ================================================== -->

            <div class="welcome">

                <div>

                    <small>
                        TRIPLE GUEST HOUSE
                    </small>

                    <h2>
                        Welcome back, <?php echo htmlspecialchars($adminName); ?>.
                    </h2>

                    <p>
                        Manage bookings, rooms, services and your guest house website from here.
                    </p>

                </div>


                <a href="../index.php"
                   target="_blank"
                   class="view-site">

                    VIEW WEBSITE
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>

                </a>

            </div>



            <!-- =================================================
                 STATISTICS
            ================================================== -->

            <div class="stats">


                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-calendar-check"></i>

                    </div>

                    <div>

                        <h3>
                            <?php echo $bookingsCount; ?>
                        </h3>

                        <p>
                            Total Bookings
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-bed"></i>

                    </div>

                    <div>

                        <h3>
                            <?php echo $roomsCount; ?>
                        </h3>

                        <p>
                            Rooms
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-spa"></i>

                    </div>

                    <div>

                        <h3>
                            <?php echo $servicesCount; ?>
                        </h3>

                        <p>
                            Services
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-envelope"></i>

                    </div>

                    <div>

                        <h3>
                            <?php echo $messagesCount; ?>
                        </h3>

                        <p>
                            Contact Messages
                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 QUICK ACTIONS
            ================================================== -->

            <div class="section-heading">

                <h2>
                    Quick Actions
                </h2>

            </div>


            <div class="quick-actions">


                <a href="bookings.php"
                   class="quick-action">

                    <i class="fa-solid fa-calendar-plus"></i>

                    <span>
                        Manage Bookings
                    </span>

                </a>


                <a href="rooms.php"
                   class="quick-action">

                    <i class="fa-solid fa-bed"></i>

                    <span>
                        Manage Rooms
                    </span>

                </a>


                <a href="services.php"
                   class="quick-action">

                    <i class="fa-solid fa-spa"></i>

                    <span>
                        Manage Services
                    </span>

                </a>


                <a href="gallery.php"
                   class="quick-action">

                    <i class="fa-solid fa-image"></i>

                    <span>
                        Update Gallery
                    </span>

                </a>


                <a href="messages.php"
                   class="quick-action">

                    <i class="fa-solid fa-message"></i>

                    <span>
                        View Messages
                    </span>

                </a>

            </div>



            <!-- =================================================
                 DASHBOARD GRID
            ================================================== -->

            <div class="dashboard-grid">


                <!-- =================================================
                     RECENT BOOKINGS
                ================================================== -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Recent Bookings
                        </h3>

                        <a href="bookings.php">
                            VIEW ALL
                        </a>

                    </div>


                    <div class="table-wrap">

                        <?php if (!empty($recentBookings)): ?>

                            <table>

                                <thead>

                                    <tr>

                                        <th>
                                            Guest
                                        </th>

                                        <th>
                                            Room
                                        </th>

                                        <th>
                                            Check-In
                                        </th>

                                        <th>
                                            Check-Out
                                        </th>

                                        <th>
                                            Total
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                <?php foreach ($recentBookings as $booking): ?>

                                    <?php

                                    $guest = getValue(
                                        $booking,
                                        ["guest_name", "name", "full_name"]
                                    );

                                    $room = getValue(
                                        $booking,
                                        ["room_name", "room"]
                                    );

                                    $checkIn = getValue(
                                        $booking,
                                        ["check_in", "checkin"]
                                    );

                                    $checkOut = getValue(
                                        $booking,
                                        ["check_out", "checkout"]
                                    );

                                    $total = getValue(
                                        $booking,
                                        ["total", "total_amount"],
                                        0
                                    );

                                    $bookingStatus = getValue(
                                        $booking,
                                        ["booking_status", "status"],
                                        "Pending"
                                    );

                                    $statusClass = strtolower(
                                        trim($bookingStatus)
                                    );

                                    ?>

                                    <tr>

                                        <td>
                                            <strong>
                                                <?php
                                                echo htmlspecialchars($guest);
                                                ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars($room);
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars($checkIn);
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars($checkOut);
                                            ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo formatMoney($total);
                                            ?>
                                        </td>

                                        <td>

                                            <span class="status <?php echo htmlspecialchars($statusClass); ?>">

                                                <?php
                                                echo htmlspecialchars($bookingStatus);
                                                ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>

                            </table>

                        <?php else: ?>

                            <div class="empty">

                                <i class="fa-regular fa-calendar-xmark"></i>

                                <br><br>

                                No bookings yet.

                            </div>

                        <?php endif; ?>

                    </div>

                </div>



                <!-- =================================================
                     BOOKING STATUS
                ================================================== -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Booking Status
                        </h3>

                        <a href="bookings.php">
                            MANAGE
                        </a>

                    </div>


                    <div class="booking-status">


                        <div class="status-item">

                            <div class="status-label">

                                <span class="status-dot pending"></span>

                                Pending

                            </div>

                            <span class="status-number">
                                <?php echo $pendingBookings; ?>
                            </span>

                        </div>


                        <div class="status-item">

                            <div class="status-label">

                                <span class="status-dot confirmed"></span>

                                Confirmed

                            </div>

                            <span class="status-number">
                                <?php echo $confirmedBookings; ?>
                            </span>

                        </div>


                        <div class="status-item">

                            <div class="status-label">

                                <span class="status-dot completed"></span>

                                Completed

                            </div>

                            <span class="status-number">
                                <?php echo $completedBookings; ?>
                            </span>

                        </div>


                        <div class="status-item">

                            <div class="status-label">

                                <span class="status-dot cancelled"></span>

                                Cancelled

                            </div>

                            <span class="status-number">
                                <?php echo $cancelledBookings; ?>
                            </span>

                        </div>


                    </div>

                </div>


            </div>



            <!-- =================================================
                 CONTACT MESSAGES
            ================================================== -->

            <div class="panel messages">

                <div class="panel-header">

                    <h3>
                        Recent Contact Messages
                    </h3>

                    <a href="messages.php">
                        VIEW ALL
                    </a>

                </div>


                <?php if (!empty($recentMessages)): ?>

                    <?php foreach ($recentMessages as $message): ?>

                        <?php

                        $messageName = getValue(
                            $message,
                            ["name", "full_name", "sender_name"]
                        );

                        $messageText = getValue(
                            $message,
                            ["message", "content", "body"],
                            "No message"
                        );

                        ?>

                        <div class="message-item">

                            <strong>

                                <?php
                                echo htmlspecialchars($messageName);
                                ?>

                            </strong>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    mb_strimwidth(
                                        $messageText,
                                        0,
                                        140,
                                        "..."
                                    )
                                );
                                ?>

                            </p>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty">
                        No contact messages yet.
                    </div>

                <?php endif; ?>

            </div>



            <!-- =================================================
                 SYSTEM OVERVIEW
            ================================================== -->

            <div class="panel"
                 style="margin-top:25px;">

                <div class="panel-header">

                    <h3>
                        System Overview
                    </h3>

                </div>


                <div style="
                    display:grid;
                    grid-template-columns:repeat(3,1fr);
                    gap:1px;
                    background:#e7eee9;
                ">


                    <div style="
                        background:#fff;
                        padding:22px;
                    ">

                        <i class="fa-solid fa-images"
                           style="color:#2f8055;"></i>

                        <h3 style="
                            color:#123c2a;
                            font-size:22px;
                            margin-top:8px;
                        ">

                            <?php echo $galleryCount; ?>

                        </h3>

                        <p style="
                            color:#89958e;
                            font-size:9px;
                        ">

                            Gallery Images

                        </p>

                    </div>



                    <div style="
                        background:#fff;
                        padding:22px;
                    ">

                        <i class="fa-solid fa-users"
                           style="color:#2f8055;"></i>

                        <h3 style="
                            color:#123c2a;
                            font-size:22px;
                            margin-top:8px;
                        ">

                            <?php echo $usersCount; ?>

                        </h3>

                        <p style="
                            color:#89958e;
                            font-size:9px;
                        ">

                            Admin Users

                        </p>

                    </div>



                    <div style="
                        background:#fff;
                        padding:22px;
                    ">

                        <i class="fa-solid fa-gears"
                           style="color:#2f8055;"></i>

                        <h3 style="
                            color:#123c2a;
                            font-size:22px;
                            margin-top:8px;
                        ">

                            Active

                        </h3>

                        <p style="
                            color:#89958e;
                            font-size:9px;
                        ">

                            System Status

                        </p>

                    </div>


                </div>

            </div>


        </section>



        <!-- FOOTER -->

        <footer class="admin-footer">

            © <?php echo date("Y"); ?>

            Triple Guest House.

            All rights reserved.

        </footer>


    </main>

</div>


</body>

</html>