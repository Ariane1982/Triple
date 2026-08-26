```php
<?php

session_start();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
| admin/contact/index.php
| ../includes/db.php = admin/includes/db.php
*/
require_once "../../includes/db.php";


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
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


function getValue($row, $keys, $default = "—")
{
    foreach ($keys as $key) {

        if (
            isset($row[$key]) &&
            $row[$key] !== null &&
            $row[$key] !== ""
        ) {
            return $row[$key];
        }

    }

    return $default;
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


/*
|--------------------------------------------------------------------------
| MESSAGE ACTIONS
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
    |--------------------------------------------------------------------------
    | MARK AS READ
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['mark_read'])) {

        $id = (int)$_POST['mark_read'];

        $stmt = $conn->prepare("
            UPDATE contact_messages
            SET status = 'read'
            WHERE id = ?
        ");

        if ($stmt) {

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

        }

        header("Location: index.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | MARK AS UNREAD
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['mark_unread'])) {

        $id = (int)$_POST['mark_unread'];

        $stmt = $conn->prepare("
            UPDATE contact_messages
            SET status = 'unread'
            WHERE id = ?
        ");

        if ($stmt) {

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

        }

        header("Location: index.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | MARK AS REPLIED
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['mark_replied'])) {

        $id = (int)$_POST['mark_replied'];

        $stmt = $conn->prepare("
            UPDATE contact_messages
            SET status = 'replied'
            WHERE id = ?
        ");

        if ($stmt) {

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

        }

        header("Location: index.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE MESSAGE
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['delete_message'])) {

        $id = (int)$_POST['delete_message'];

        $stmt = $conn->prepare("
            DELETE FROM contact_messages
            WHERE id = ?
        ");

        if ($stmt) {

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

        }

        header("Location: index.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | BULK DELETE
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['bulk_delete'])) {

        if (
            isset($_POST['selected_messages']) &&
            is_array($_POST['selected_messages'])
        ) {

            $ids = $_POST['selected_messages'];

            $stmt = $conn->prepare("
                DELETE FROM contact_messages
                WHERE id = ?
            ");

            if ($stmt) {

                foreach ($ids as $id) {

                    $messageId = (int)$id;

                    $stmt->bind_param(
                        "i",
                        $messageId
                    );

                    $stmt->execute();
                }

                $stmt->close();
            }
        }

        header("Location: index.php");
        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | BULK MARK READ
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['bulk_read'])) {

        if (
            isset($_POST['selected_messages']) &&
            is_array($_POST['selected_messages'])
        ) {

            $ids = $_POST['selected_messages'];

            $stmt = $conn->prepare("
                UPDATE contact_messages
                SET status = 'read'
                WHERE id = ?
            ");

            if ($stmt) {

                foreach ($ids as $id) {

                    $messageId = (int)$id;

                    $stmt->bind_param(
                        "i",
                        $messageId
                    );

                    $stmt->execute();
                }

                $stmt->close();
            }
        }

        header("Location: index.php");
        exit;
    }
}


/*
|--------------------------------------------------------------------------
| SEARCH / FILTERS
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : "";

$statusFilter = isset($_GET['status'])
    ? trim($_GET['status'])
    : "";

$subjectFilter = isset($_GET['subject'])
    ? trim($_GET['subject'])
    : "";


/*
|--------------------------------------------------------------------------
| MESSAGE STATISTICS
|--------------------------------------------------------------------------
*/

$totalMessages = 0;
$unreadMessages = 0;
$readMessages = 0;
$repliedMessages = 0;

$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM contact_messages
");

if ($result) {

    $row = $result->fetch_assoc();

    $totalMessages = (int)$row['total'];
}


$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM contact_messages
    WHERE LOWER(status) = 'unread'
       OR LOWER(status) = 'new'
");

if ($result) {

    $row = $result->fetch_assoc();

    $unreadMessages = (int)$row['total'];
}


$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM contact_messages
    WHERE LOWER(status) = 'read'
");

if ($result) {

    $row = $result->fetch_assoc();

    $readMessages = (int)$row['total'];
}


$result = $conn->query("
    SELECT COUNT(*) AS total
    FROM contact_messages
    WHERE LOWER(status) = 'replied'
");

if ($result) {

    $row = $result->fetch_assoc();

    $repliedMessages = (int)$row['total'];
}


/*
|--------------------------------------------------------------------------
| SUBJECT COUNTS
|--------------------------------------------------------------------------
*/

$roomMessages = 0;
$saunaMessages = 0;
$massageMessages = 0;
$generalMessages = 0;

$result = $conn->query("
    SELECT
        SUM(subject = 'Room Reservation') AS rooms,
        SUM(subject = 'Sauna') AS sauna,
        SUM(subject = 'Massage') AS massage,
        SUM(subject = 'General Enquiry') AS general_enquiry
    FROM contact_messages
");

if ($result) {

    $row = $result->fetch_assoc();

    $roomMessages = (int)($row['rooms'] ?? 0);
    $saunaMessages = (int)($row['sauna'] ?? 0);
    $massageMessages = (int)($row['massage'] ?? 0);
    $generalMessages = (int)($row['general_enquiry'] ?? 0);
}


/*
|--------------------------------------------------------------------------
| BUILD MESSAGE QUERY
|--------------------------------------------------------------------------
*/

$where = [];
$params = [];
$types = "";


if ($search !== "") {

    $where[] = "
        (
            name LIKE ?
            OR phone LIKE ?
            OR email LIKE ?
            OR subject LIKE ?
            OR message LIKE ?
        )
    ";

    $searchValue = "%" . $search . "%";

    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;

    $types .= "sssss";
}


if ($statusFilter !== "") {

    if ($statusFilter === "unread") {

        $where[] = "
            (
                LOWER(status) = 'unread'
                OR LOWER(status) = 'new'
            )
        ";

    } else {

        $where[] = "LOWER(status) = ?";

        $params[] = strtolower($statusFilter);

        $types .= "s";
    }
}


if ($subjectFilter !== "") {

    $where[] = "subject = ?";

    $params[] = $subjectFilter;

    $types .= "s";
}


$sql = "
    SELECT *
    FROM contact_messages
";


if (!empty($where)) {

    $sql .= "
        WHERE " . implode(" AND ", $where);

}


$sql .= "
    ORDER BY
        CASE
            WHEN LOWER(status) = 'unread' THEN 0
            WHEN LOWER(status) = 'new' THEN 0
            ELSE 1
        END,
        id DESC
";


$stmt = $conn->prepare($sql);

$messages = [];


if ($stmt) {

    if (!empty($params)) {

        $stmt->bind_param(
            $types,
            ...$params
        );

    }

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {

        $messages[] = $row;

    }

    $stmt->close();
}


/*
|--------------------------------------------------------------------------
| PAGE TITLE
|--------------------------------------------------------------------------
*/

$pageTitle = "Messages";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Messages | Triple Guest House
    </title>


    <!-- GOOGLE FONTS -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <!-- FONT AWESOME -->

    <link
        rel="stylesheet"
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


body {
    font-family: "Poppins", sans-serif;
    background: #f5f8f6;
    color: #26372e;
}


a {
    text-decoration: none;
}


button,
input,
select {
    font-family: "Poppins", sans-serif;
}


/* =========================================================
   LAYOUT
========================================================= */

.admin-layout {
    display: flex;
    min-height: 100vh;
}


/* =========================================================
   SIDEBAR
========================================================= */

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


/* =========================================================
   MAIN
========================================================= */

.main {
    margin-left: 255px;
    width: calc(100% - 255px);
}


/* =========================================================
   TOPBAR
========================================================= */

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


/* =========================================================
   CONTENT
========================================================= */

.content {
    padding: 35px;
}


/* =========================================================
   PAGE INTRO
========================================================= */

.page-intro {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 25px;
}


.page-intro small {
    color: #2f8055;
    font-size: 8px;
    letter-spacing: 3px;
    font-weight: 600;
}


.page-intro h2 {
    font-family: "Playfair Display", serif;
    color: #123c2a;
    font-size: 29px;
    margin-top: 7px;
}


.page-intro p {
    color: #7f8d85;
    font-size: 10px;
    margin-top: 5px;
}


.compose-btn {
    background: #2f8055;
    color: #fff;
    padding: 12px 18px;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: .8px;
    border: none;
    cursor: pointer;
}


.compose-btn:hover {
    background: #123c2a;
}


/* =========================================================
   STAT CARDS
========================================================= */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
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


/* =========================================================
   SUBJECT OVERVIEW
========================================================= */

.subject-overview {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 25px;
}


.subject-card {
    background: #fff;
    border: 1px solid #e5ede8;
    padding: 17px;
    display: flex;
    align-items: center;
    gap: 12px;
}


.subject-card i {
    color: #2f8055;
    font-size: 15px;
}


.subject-card span {
    display: block;
    color: #819087;
    font-size: 8px;
}


.subject-card strong {
    display: block;
    color: #123c2a;
    font-size: 17px;
    margin-top: 2px;
}


/* =========================================================
   MESSAGE PANEL
========================================================= */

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


.panel-header span {
    color: #89958e;
    font-size: 8px;
}


/* =========================================================
   FILTER BAR
========================================================= */

.filters {
    padding: 18px 22px;
    background: #f8faf9;
    border-bottom: 1px solid #e7eee9;
}


.filter-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 10px;
}


.filter-input,
.filter-select {
    height: 38px;
    border: 1px solid #dfe8e2;
    background: #fff;
    padding: 0 12px;
    color: #526158;
    font-size: 9px;
    outline: none;
}


.filter-input:focus,
.filter-select:focus {
    border-color: #2f8055;
}


.filter-button {
    border: none;
    background: #123c2a;
    color: #fff;
    padding: 0 18px;
    font-size: 9px;
    cursor: pointer;
}


.clear-button {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2f8055;
    font-size: 9px;
    padding: 0 10px;
}


/* =========================================================
   BULK ACTIONS
========================================================= */

.bulk-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 22px;
    border-bottom: 1px solid #edf1ee;
}


.bulk-left {
    color: #89958e;
    font-size: 8px;
}


.bulk-actions {
    display: flex;
    gap: 7px;
}


.bulk-btn {
    border: 1px solid #dce7e0;
    background: #fff;
    color: #526158;
    padding: 7px 10px;
    font-size: 8px;
    cursor: pointer;
}


.bulk-btn:hover {
    border-color: #2f8055;
    color: #2f8055;
}


.bulk-btn.delete:hover {
    border-color: #b65353;
    color: #b65353;
}


/* =========================================================
   MESSAGE TABLE
========================================================= */

.table-wrap {
    overflow-x: auto;
}


.message-table {
    width: 100%;
    border-collapse: collapse;
}


.message-table th {
    background: #f7faf8;
    color: #738179;
    font-size: 8px;
    text-transform: uppercase;
    letter-spacing: .8px;
    padding: 13px;
    text-align: left;
    white-space: nowrap;
}


.message-table td {
    padding: 14px 13px;
    border-top: 1px solid #edf1ee;
    font-size: 9px;
    color: #506057;
    vertical-align: middle;
}


.message-table tr:hover {
    background: #fbfdfc;
}


.message-table tr.unread {
    background: #f3faf6;
}


.message-table tr.unread td {
    border-top-color: #dcefe4;
}


.checkbox {
    width: 15px;
    height: 15px;
    accent-color: #2f8055;
}


.sender {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 175px;
}


.sender-avatar {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    background: #eaf5ee;
    color: #2f8055;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 11px;
    font-weight: 600;
}


.sender-name {
    color: #123c2a;
    font-weight: 600;
    font-size: 9px;
}


.sender-email {
    color: #89958e;
    font-size: 7px;
    margin-top: 2px;
}


.subject {
    color: #123c2a;
    font-weight: 600;
}


.message-preview {
    max-width: 280px;
    color: #89958e;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}


.date {
    color: #89958e;
    font-size: 8px;
    white-space: nowrap;
}


/* =========================================================
   STATUS
========================================================= */

.status {
    display: inline-block;
    padding: 5px 9px;
    font-size: 7px;
    font-weight: 600;
    text-transform: uppercase;
    border-radius: 20px;
}


.status.unread,
.status.new {
    background: #fff6df;
    color: #a77b17;
}


.status.read {
    background: #e8f6ed;
    color: #2f8055;
}


.status.replied {
    background: #e7f0f7;
    color: #39739c;
}


.status.archived {
    background: #edf0ef;
    color: #6f7c75;
}


/* =========================================================
   ACTIONS
========================================================= */

.message-actions {
    display: flex;
    align-items: center;
    gap: 5px;
}


.action-btn {
    width: 30px;
    height: 30px;
    border: 1px solid #e0e8e3;
    background: #fff;
    color: #6f7d75;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 9px;
}


.action-btn:hover {
    border-color: #2f8055;
    color: #2f8055;
}


.action-btn.whatsapp:hover {
    border-color: #2f8055;
    background: #eaf5ee;
}


.action-btn.email:hover {
    border-color: #39739c;
    color: #39739c;
}


.action-btn.delete:hover {
    border-color: #b65353;
    color: #b65353;
}


/* =========================================================
   EMPTY
========================================================= */

.empty {
    padding: 60px 25px;
    text-align: center;
    color: #8b9891;
    font-size: 9px;
}


.empty i {
    font-size: 28px;
    color: #bde3cc;
    margin-bottom: 12px;
}


.empty h3 {
    color: #123c2a;
    font-family: "Playfair Display", serif;
    font-size: 20px;
    margin-bottom: 5px;
}


.empty p {
    color: #89958e;
    font-size: 9px;
}


/* =========================================================
   FOOTER
========================================================= */

.admin-footer {
    padding: 25px 35px;
    text-align: center;
    color: #8b9891;
    font-size: 8px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 1150px) {

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .subject-overview {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-form {
        grid-template-columns: 1fr 1fr;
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

    .page-intro {
        display: block;
    }

    .compose-btn {
        display: inline-block;
        margin-top: 15px;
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

    .stats {
        grid-template-columns: 1fr 1fr;
    }

    .subject-overview {
        grid-template-columns: 1fr 1fr;
    }

    .filter-form {
        grid-template-columns: 1fr;
    }

    .bulk-bar {
        display: block;
    }

    .bulk-actions {
        margin-top: 10px;
    }

}


@media(max-width: 450px) {

    .stats,
    .subject-overview {
        grid-template-columns: 1fr;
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
                src="../../images/logo.jpeg"
                alt="Triple Guest House">

            <div class="brand-text">

                <h2>Triple</h2>

                <span>GUEST HOUSE</span>

            </div>

        </div>


        <div class="sidebar-title">
            MAIN
        </div>


        <a href="../dashboard.php">

            <i class="fa-solid fa-chart-line"></i>

            Dashboard

        </a>


        <a href="../bookings/index.php">

            <i class="fa-solid fa-calendar-check"></i>

            Bookings

        </a>


        <div class="sidebar-title">
            MANAGEMENT
        </div>


        <a href="../rooms/index.php">

            <i class="fa-solid fa-bed"></i>

            Rooms

        </a>


        <a href="../wellness/index.php">

            <i class="fa-solid fa-spa"></i>

            Sauna & Wellness

        </a>


        <a href="../services.php">

            <i class="fa-solid fa-spa"></i>

            Services

        </a>


        <a href="../gallery/index.php">

            <i class="fa-solid fa-images"></i>

            Gallery

        </a>


        <a href="index.php"
           class="active">

            <i class="fa-solid fa-envelope"></i>

            Messages

        </a>


        <div class="sidebar-title">
            SYSTEM
        </div>


        <a href="../settings.php">

            <i class="fa-solid fa-gear"></i>

            Settings

        </a>


        <a href="../users.php">

            <i class="fa-solid fa-users"></i>

            Admin Users

        </a>


        <a href="../../index.php"
           target="_blank">

            <i class="fa-solid fa-globe"></i>

            View Website

        </a>


        <a href="../logout.php"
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
                    Messages
                </h1>

                <p>
                    Manage communication with your guests
                </p>

            </div>


            <div class="admin-profile">

                <div class="admin-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>


                <div>

                    <strong>
                        <?= e($adminName) ?>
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
                 PAGE INTRO
            ================================================== -->

            <div class="page-intro">

                <div>

                    <small>
                        COMMUNICATION CENTER
                    </small>

                    <h2>
                        Guest Messages
                    </h2>

                    <p>
                        View, manage and respond to enquiries from your website.
                    </p>

                </div>


                <a
                    href="../../contact.php"
                    target="_blank"
                    class="compose-btn">

                    <i class="fa-solid fa-globe"></i>

                    VIEW CONTACT PAGE

                </a>

            </div>



            <!-- =================================================
                 STATISTICS
            ================================================== -->

            <div class="stats">


                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-envelope"></i>

                    </div>

                    <div>

                        <h3>
                            <?= $totalMessages ?>
                        </h3>

                        <p>
                            Total Messages
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-envelope-open"></i>

                    </div>

                    <div>

                        <h3>
                            <?= $unreadMessages ?>
                        </h3>

                        <p>
                            Unread Messages
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-eye"></i>

                    </div>

                    <div>

                        <h3>
                            <?= $readMessages ?>
                        </h3>

                        <p>
                            Read Messages
                        </p>

                    </div>

                </div>



                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="fa-solid fa-reply"></i>

                    </div>

                    <div>

                        <h3>
                            <?= $repliedMessages ?>
                        </h3>

                        <p>
                            Replied Messages
                        </p>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 SUBJECT OVERVIEW
            ================================================== -->

            <div class="subject-overview">


                <div class="subject-card">

                    <i class="fa-solid fa-bed"></i>

                    <div>

                        <span>
                            Room Reservations
                        </span>

                        <strong>
                            <?= $roomMessages ?>
                        </strong>

                    </div>

                </div>


                <div class="subject-card">

                    <i class="fa-solid fa-hot-tub-person"></i>

                    <div>

                        <span>
                            Sauna Enquiries
                        </span>

                        <strong>
                            <?= $saunaMessages ?>
                        </strong>

                    </div>

                </div>


                <div class="subject-card">

                    <i class="fa-solid fa-spa"></i>

                    <div>

                        <span>
                            Massage Enquiries
                        </span>

                        <strong>
                            <?= $massageMessages ?>
                        </strong>

                    </div>

                </div>


                <div class="subject-card">

                    <i class="fa-solid fa-circle-question"></i>

                    <div>

                        <span>
                            General Enquiries
                        </span>

                        <strong>
                            <?= $generalMessages ?>
                        </strong>

                    </div>

                </div>

            </div>



            <!-- =================================================
                 MESSAGE PANEL
            ================================================== -->

            <div class="panel">


                <div class="panel-header">

                    <h3>
                        All Contact Messages
                    </h3>

                    <span>
                        <?= count($messages) ?> message(s)
                    </span>

                </div>



                <!-- =================================================
                     FILTERS
                ================================================== -->

                <div class="filters">

                    <form
                        method="GET"
                        class="filter-form">


                        <input
                            type="text"
                            name="search"
                            class="filter-input"
                            value="<?= e($search) ?>"
                            placeholder="Search name, phone, email or message...">


                        <select
                            name="status"
                            class="filter-select">

                            <option value="">
                                All Statuses
                            </option>

                            <option
                                value="unread"
                                <?= $statusFilter === "unread" ? "selected" : "" ?>>

                                Unread

                            </option>

                            <option
                                value="read"
                                <?= $statusFilter === "read" ? "selected" : "" ?>>

                                Read

                            </option>

                            <option
                                value="replied"
                                <?= $statusFilter === "replied" ? "selected" : "" ?>>

                                Replied

                            </option>

                        </select>



                        <select
                            name="subject"
                            class="filter-select">

                            <option value="">
                                All Subjects
                            </option>

                            <option
                                value="Room Reservation"
                                <?= $subjectFilter === "Room Reservation" ? "selected" : "" ?>>

                                Room Reservation

                            </option>

                            <option
                                value="Sauna"
                                <?= $subjectFilter === "Sauna" ? "selected" : "" ?>>

                                Sauna

                            </option>

                            <option
                                value="Massage"
                                <?= $subjectFilter === "Massage" ? "selected" : "" ?>>

                                Massage

                            </option>

                            <option
                                value="General Enquiry"
                                <?= $subjectFilter === "General Enquiry" ? "selected" : "" ?>>

                                General Enquiry

                            </option>

                            <option
                                value="Other"
                                <?= $subjectFilter === "Other" ? "selected" : "" ?>>

                                Other

                            </option>

                        </select>



                        <button
                            type="submit"
                            class="filter-button">

                            <i class="fa-solid fa-filter"></i>

                            FILTER

                        </button>


                    </form>


                    <?php if (
                        $search !== "" ||
                        $statusFilter !== "" ||
                        $subjectFilter !== ""
                    ): ?>

                        <a
                            href="index.php"
                            class="clear-button">

                            <i class="fa-solid fa-xmark"></i>

                            Clear filters

                        </a>

                    <?php endif; ?>

                </div>



                <!-- =================================================
                     BULK ACTIONS
                ================================================== -->

                <form
                    method="POST"
                    id="bulkForm">


                    <div class="bulk-bar">

                        <div class="bulk-left">

                            <i class="fa-solid fa-circle-info"></i>

                            Select messages to perform bulk actions.

                        </div>


                        <div class="bulk-actions">

                            <button
                                type="submit"
                                name="bulk_read"
                                class="bulk-btn">

                                <i class="fa-solid fa-envelope-open"></i>

                                Mark Read

                            </button>


                            <button
                                type="submit"
                                name="bulk_delete"
                                class="bulk-btn delete"
                                onclick="return confirm('Delete the selected messages?');">

                                <i class="fa-solid fa-trash"></i>

                                Delete

                            </button>

                        </div>

                    </div>



                    <!-- =================================================
                         TABLE
                    ================================================== -->

                    <div class="table-wrap">

                        <?php if (!empty($messages)): ?>

                            <table class="message-table">

                                <thead>

                                    <tr>

                                        <th width="35">

                                            <input
                                                type="checkbox"
                                                class="checkbox"
                                                id="selectAll">

                                        </th>


                                        <th>
                                            Guest
                                        </th>


                                        <th>
                                            Subject
                                        </th>


                                        <th>
                                            Message
                                        </th>


                                        <th>
                                            Phone
                                        </th>


                                        <th>
                                            Status
                                        </th>


                                        <th>
                                            Date
                                        </th>


                                        <th>
                                            Actions
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>


                                <?php foreach ($messages as $message): ?>


                                    <?php

                                    $id = (int)$message['id'];

                                    $name = getValue(
                                        $message,
                                        ['name'],
                                        'Guest'
                                    );

                                    $phone = getValue(
                                        $message,
                                        ['phone']
                                    );

                                    $email = getValue(
                                        $message,
                                        ['email']
                                    );

                                    $subject = getValue(
                                        $message,
                                        ['subject'],
                                        'General Enquiry'
                                    );

                                    $messageText = getValue(
                                        $message,
                                        ['message'],
                                        'No message'
                                    );

                                    $status = strtolower(
                                        trim(
                                            getValue(
                                                $message,
                                                ['status'],
                                                'unread'
                                            )
                                        )
                                    );

                                    $createdAt = getValue(
                                        $message,
                                        ['created_at']
                                    );


                                    $initial = strtoupper(
                                        substr(
                                            trim($name),
                                            0,
                                            1
                                        )
                                    );


                                    $preview = mb_strimwidth(
                                        $messageText,
                                        0,
                                        100,
                                        "..."
                                    );


                                    $formattedDate = "—";

                                    if (
                                        $createdAt !== "—" &&
                                        strtotime($createdAt)
                                    ) {

                                        $formattedDate =
                                            date(
                                                "d M Y, H:i",
                                                strtotime($createdAt)
                                            );

                                    }


                                    $whatsappMessage =
                                        "Hello " .
                                        $name .
                                        ",\n\n" .
                                        "Thank you for contacting Triple Guest House regarding " .
                                        $subject .
                                        ".\n\n" .
                                        "We have received your message and would be happy to assist you.";


                                    $whatsappUrl =
                                        "https://wa.me/" .
                                        preg_replace(
                                            '/[^0-9]/',
                                            '',
                                            $phone
                                        ) .
                                        "?text=" .
                                        urlencode(
                                            $whatsappMessage
                                        );


                                    $emailSubject =
                                        "Re: " . $subject;


                                    $emailBody =
                                        "Hello " .
                                        $name .
                                        ",%0D%0A%0D%0A" .
                                        "Thank you for contacting Triple Guest House.%0D%0A%0D%0A";


                                    ?>


                                    <tr
                                        class="<?= (
                                            $status === 'unread' ||
                                            $status === 'new'
                                        ) ? 'unread' : '' ?>">


                                        <td>

                                            <input
                                                type="checkbox"
                                                name="selected_messages[]"
                                                value="<?= $id ?>"
                                                class="checkbox message-check">

                                        </td>



                                        <td>

                                            <div class="sender">


                                                <div class="sender-avatar">

                                                    <?= e($initial) ?>

                                                </div>


                                                <div>

                                                    <div class="sender-name">

                                                        <?= e($name) ?>

                                                    </div>


                                                    <div class="sender-email">

                                                        <?= e($email) ?>

                                                    </div>

                                                </div>

                                            </div>

                                        </td>



                                        <td>

                                            <span class="subject">

                                                <?= e($subject) ?>

                                            </span>

                                        </td>



                                        <td>

                                            <div class="message-preview">

                                                <?= e($preview) ?>

                                            </div>

                                        </td>



                                        <td>

                                            <?= e($phone) ?>

                                        </td>



                                        <td>

                                            <span
                                                class="status <?= e($status) ?>">

                                                <?= e($status) ?>

                                            </span>

                                        </td>



                                        <td>

                                            <span class="date">

                                                <?= e($formattedDate) ?>

                                            </span>

                                        </td>



                                        <td>

                                            <div class="message-actions">


                                                <!-- VIEW -->

                                                <button
                                                    type="button"
                                                    class="action-btn"
                                                    title="View Message"
                                                    onclick="openMessage(
                                                        <?= htmlspecialchars(
                                                            json_encode([
                                                                'id' => $id,
                                                                'name' => $name,
                                                                'phone' => $phone,
                                                                'email' => $email,
                                                                'subject' => $subject,
                                                                'message' => $messageText,
                                                                'status' => $status,
                                                                'created_at' => $formattedDate
                                                            ]),
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    )">

                                                    <i class="fa-solid fa-eye"></i>

                                                </button>



                                                <!-- WHATSAPP -->

                                                <?php if ($phone !== "—" && $phone !== ""): ?>

                                                    <a
                                                        href="<?= e($whatsappUrl) ?>"
                                                        target="_blank"
                                                        class="action-btn whatsapp"
                                                        title="Reply on WhatsApp">

                                                        <i class="fa-brands fa-whatsapp"></i>

                                                    </a>

                                                <?php endif; ?>



                                                <!-- EMAIL -->

                                                <?php if ($email !== "—" && $email !== ""): ?>

                                                    <a
                                                        href="mailto:<?= e($email) ?>?subject=<?= urlencode($emailSubject) ?>&body=<?= $emailBody ?>"
                                                        class="action-btn email"
                                                        title="Reply by Email">

                                                        <i class="fa-solid fa-reply"></i>

                                                    </a>

                                                <?php endif; ?>



                                                <!-- STATUS -->

                                                <?php if (
                                                    $status === "unread" ||
                                                    $status === "new"
                                                ): ?>

                                                    <button
                                                        type="submit"
                                                        name="mark_read"
                                                        value="<?= $id ?>"
                                                        class="action-btn"
                                                        title="Mark as Read">

                                                        <i class="fa-solid fa-envelope-open"></i>

                                                    </button>

                                                <?php else: ?>

                                                    <button
                                                        type="submit"
                                                        name="mark_unread"
                                                        value="<?= $id ?>"
                                                        class="action-btn"
                                                        title="Mark as Unread">

                                                        <i class="fa-solid fa-envelope"></i>

                                                    </button>

                                                <?php endif; ?>



                                                <!-- DELETE -->

                                                <button
                                                    type="submit"
                                                    name="delete_message"
                                                    value="<?= $id ?>"
                                                    class="action-btn delete"
                                                    title="Delete"
                                                    onclick="return confirm('Delete this message permanently?');">

                                                    <i class="fa-solid fa-trash"></i>

                                                </button>


                                            </div>

                                        </td>

                                    </tr>


                                <?php endforeach; ?>


                                </tbody>

                            </table>


                        <?php else: ?>


                            <div class="empty">

                                <i class="fa-regular fa-envelope-open"></i>

                                <h3>
                                    No Messages Found
                                </h3>

                                <p>
                                    There are no contact messages matching your current filters.
                                </p>

                            </div>


                        <?php endif; ?>

                    </div>


                </form>

            </div>


        </section>



        <!-- FOOTER -->

        <footer class="admin-footer">

            © <?= date("Y") ?>

            Triple Guest House.

            All rights reserved.

        </footer>


    </main>

</div>



<!-- =========================================================
     MESSAGE VIEW MODAL
========================================================= -->

<div
    id="messageModal"
    class="modal-overlay"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(18,60,42,.55);
        z-index:3000;
        align-items:center;
        justify-content:center;
        padding:20px;
    ">


    <div
        style="
            width:100%;
            max-width:650px;
            max-height:90vh;
            overflow-y:auto;
            background:#fff;
            box-shadow:0 20px 60px rgba(0,0,0,.2);
        ">


        <!-- MODAL HEADER -->

        <div
            style="
                padding:20px 25px;
                border-bottom:1px solid #e7eee9;
                display:flex;
                justify-content:space-between;
                align-items:center;
            ">

            <div>

                <small
                    style="
                        color:#2f8055;
                        font-size:8px;
                        letter-spacing:2px;
                    ">

                    CONTACT MESSAGE

                </small>


                <h2
                    id="modalSubject"
                    style="
                        font-family:'Playfair Display',serif;
                        color:#123c2a;
                        font-size:22px;
                        margin-top:5px;
                    ">

                    Message

                </h2>

            </div>


            <button
                type="button"
                onclick="closeMessage()"
                style="
                    width:35px;
                    height:35px;
                    border:1px solid #e3ebe6;
                    background:#fff;
                    color:#68776e;
                    cursor:pointer;
                ">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>



        <!-- MODAL CONTENT -->

        <div style="padding:25px;">


            <div
                style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:15px;
                    margin-bottom:25px;
                ">


                <div>

                    <small
                        style="
                            display:block;
                            color:#89958e;
                            font-size:7px;
                            text-transform:uppercase;
                            letter-spacing:1px;
                        ">

                        Guest

                    </small>


                    <strong
                        id="modalName"
                        style="
                            display:block;
                            color:#123c2a;
                            font-size:11px;
                            margin-top:4px;
                        ">

                    </strong>

                </div>



                <div>

                    <small
                        style="
                            display:block;
                            color:#89958e;
                            font-size:7px;
                            text-transform:uppercase;
                            letter-spacing:1px;
                        ">

                        Date

                    </small>


                    <strong
                        id="modalDate"
                        style="
                            display:block;
                            color:#123c2a;
                            font-size:11px;
                            margin-top:4px;
                        ">

                    </strong>

                </div>



                <div>

                    <small
                        style="
                            display:block;
                            color:#89958e;
                            font-size:7px;
                            text-transform:uppercase;
                            letter-spacing:1px;
                        ">

                        Phone

                    </small>


                    <a
                        id="modalPhone"
                        href="#"
                        style="
                            display:block;
                            color:#2f8055;
                            font-size:10px;
                            margin-top:4px;
                        ">

                    </a>

                </div>



                <div>

                    <small
                        style="
                            display:block;
                            color:#89958e;
                            font-size:7px;
                            text-transform:uppercase;
                            letter-spacing:1px;
                        ">

                        Email

                    </small>


                    <a
                        id="modalEmail"
                        href="#"
                        style="
                            display:block;
                            color:#2f8055;
                            font-size:10px;
                            margin-top:4px;
                            word-break:break-word;
                        ">

                    </a>

                </div>


            </div>



            <div
                style="
                    background:#f7faf8;
                    border-left:3px solid #2f8055;
                    padding:20px;
                ">

                <small
                    style="
                        color:#89958e;
                        font-size:7px;
                        text-transform:uppercase;
                        letter-spacing:1px;
                    ">

                    Message

                </small>


                <p
                    id="modalMessage"
                    style="
                        color:#506057;
                        font-size:10px;
                        line-height:1.8;
                        white-space:pre-wrap;
                        margin-top:10px;
                    ">

                </p>

            </div>


        </div>



        <!-- MODAL FOOTER -->

        <div
            style="
                padding:18px 25px;
                border-top:1px solid #e7eee9;
                display:flex;
                justify-content:flex-end;
                gap:10px;
            ">


            <a
                id="modalWhatsApp"
                href="#"
                target="_blank"
                style="
                    background:#eaf5ee;
                    color:#2f8055;
                    padding:10px 15px;
                    font-size:8px;
                    font-weight:600;
                ">

                <i class="fa-brands fa-whatsapp"></i>

                WhatsApp

            </a>


            <a
                id="modalEmailButton"
                href="#"
                style="
                    background:#123c2a;
                    color:#fff;
                    padding:10px 15px;
                    font-size:8px;
                    font-weight:600;
                ">

                <i class="fa-solid fa-reply"></i>

                Reply by Email

            </a>

        </div>

    </div>

</div>



<script>

/*
|--------------------------------------------------------------------------
| SELECT ALL
|--------------------------------------------------------------------------
*/

const selectAll =
    document.getElementById("selectAll");

if (selectAll) {

    selectAll.addEventListener(
        "change",
        function () {

            document
                .querySelectorAll(".message-check")
                .forEach(function (checkbox) {

                    checkbox.checked =
                        selectAll.checked;

                });

        }
    );

}


/*
|--------------------------------------------------------------------------
| MESSAGE MODAL
|--------------------------------------------------------------------------
*/

function openMessage(message) {

    document
        .getElementById("modalSubject")
        .textContent =
        message.subject || "Contact Message";


    document
        .getElementById("modalName")
        .textContent =
        message.name || "Guest";


    document
        .getElementById("modalDate")
        .textContent =
        message.created_at || "—";


    document
        .getElementById("modalPhone")
        .textContent =
        message.phone || "—";


    document
        .getElementById("modalEmail")
        .textContent =
        message.email || "—";


    document
        .getElementById("modalMessage")
        .textContent =
        message.message || "No message";


    /*
    |--------------------------------------------------------------------------
    | PHONE
    |--------------------------------------------------------------------------
    */

    const phone =
        String(message.phone || "")
        .replace(/[^0-9]/g, "");


    const whatsappText =
        "Hello " +
        (message.name || "Guest") +
        ",\n\n" +
        "Thank you for contacting Triple Guest House regarding " +
        (message.subject || "your enquiry") +
        ".\n\n" +
        "We have received your message and would be happy to assist you.";


    document
        .getElementById("modalWhatsApp")
        .href =
        "https://wa.me/" +
        phone +
        "?text=" +
        encodeURIComponent(
            whatsappText
        );


    /*
    |--------------------------------------------------------------------------
    | EMAIL
    |--------------------------------------------------------------------------
    */

    const email =
        message.email || "";


    document
        .getElementById("modalEmail")
        .href =
        "mailto:" + email;


    document
        .getElementById("modalEmailButton")
        .href =
        "mailto:" +
        email +
        "?subject=" +
        encodeURIComponent(
            "Re: " +
            (message.subject || "Triple Guest House Enquiry")
        );


    /*
    |--------------------------------------------------------------------------
    | SHOW MODAL
    |--------------------------------------------------------------------------
    */

    document
        .getElementById("messageModal")
        .style.display =
        "flex";

}


/*
|--------------------------------------------------------------------------
| CLOSE MODAL
|--------------------------------------------------------------------------
*/

function closeMessage() {

    document
        .getElementById("messageModal")
        .style.display =
        "none";

}


/*
|--------------------------------------------------------------------------
| CLOSE WHEN CLICKING OUTSIDE
|--------------------------------------------------------------------------
*/

document
    .getElementById("messageModal")
    .addEventListener(
        "click",
        function (event) {

            if (
                event.target === this
            ) {

                closeMessage();

            }

        }
    );


/*
|--------------------------------------------------------------------------
| ESCAPE KEY
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "keydown",
    function (event) {

        if (event.key === "Escape") {

            closeMessage();

        }

    }
);

</script>


</body>

</html>
```
