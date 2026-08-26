```php
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../includes/db.php";


/* =====================================================
   CHECK BOOKING ID
===================================================== */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$bookingId = (int) $_GET['id'];

$error = "";
$success = "";


/* =====================================================
   GET ROOMS
===================================================== */

$rooms = [];

$roomResult = $conn->query("
    SELECT id, room_name, price, status
    FROM rooms
    ORDER BY room_name ASC
");

if ($roomResult) {
    while ($room = $roomResult->fetch_assoc()) {
        $rooms[] = $room;
    }
}


/* =====================================================
   GET CURRENT BOOKING
===================================================== */

$stmt = $conn->prepare("
    SELECT *
    FROM bookings
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $bookingId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();

    header("Location: index.php");
    exit;
}

$booking = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   UPDATE BOOKING
===================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $guestName = trim($_POST['guest_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $checkIn = trim($_POST['check_in'] ?? '');
    $checkOut = trim($_POST['check_out'] ?? '');

    $adults = (int) ($_POST['adults'] ?? 0);
    $children = (int) ($_POST['children'] ?? 0);

    $room = trim($_POST['room'] ?? '');

    $total = (float) ($_POST['total'] ?? 0);

    $specialRequest = trim(
        $_POST['special_request'] ?? ''
    );

    $bookingStatus = trim(
        $_POST['booking_status'] ?? 'Pending'
    );


    /* =================================================
       VALIDATION
    ================================================= */

    if ($guestName === '') {

        $error = "Guest name is required.";

    } elseif ($phone === '') {

        $error = "Phone number is required.";

    } elseif ($checkIn === '') {

        $error = "Check-in date is required.";

    } elseif ($checkOut === '') {

        $error = "Check-out date is required.";

    } elseif ($room === '') {

        $error = "Please select a room.";

    } elseif ($adults < 1) {

        $error = "At least one adult is required.";

    } elseif ($total < 0) {

        $error = "Total amount cannot be negative.";

    } else {


        /* =============================================
           DATE VALIDATION
        ============================================= */

        if (
            strtotime($checkIn) === false ||
            strtotime($checkOut) === false
        ) {

            $error = "Please enter valid dates.";

        } elseif (
            strtotime($checkOut) <= strtotime($checkIn)
        ) {

            $error = "Check-out must be after check-in.";

        }


        /* =============================================
           STATUS VALIDATION
        ============================================= */

        $allowedStatuses = [
            'Pending',
            'Confirmed',
            'Completed',
            'Cancelled'
        ];

        if (
            $error === "" &&
            !in_array($bookingStatus, $allowedStatuses, true)
        ) {

            $error = "Invalid booking status.";

        }


        /* =============================================
           UPDATE
        ============================================= */

        if ($error === "") {

            $update = $conn->prepare("
                UPDATE bookings
                SET
                    guest_name = ?,
                    phone = ?,
                    email = ?,
                    check_in = ?,
                    check_out = ?,
                    adults = ?,
                    children = ?,
                    room = ?,
                    total = ?,
                    special_request = ?,
                    booking_status = ?
                WHERE id = ?
            ");

            if (!$update) {

                $error =
                    "Database error: " .
                    $conn->error;

            } else {

                /*
                 * room is handled as a string here because
                 * your existing bookings table may store the
                 * room value differently.
                 */

                $update->bind_param(
                    "sssssiiidssi",
                    $guestName,
                    $phone,
                    $email,
                    $checkIn,
                    $checkOut,
                    $adults,
                    $children,
                    $room,
                    $total,
                    $specialRequest,
                    $bookingStatus,
                    $bookingId
                );


                if ($update->execute()) {

                    $success =
                        "Booking updated successfully.";

                    /* =================================
                       REFRESH BOOKING DATA
                    ================================= */

                    $booking['guest_name'] =
                        $guestName;

                    $booking['phone'] =
                        $phone;

                    $booking['email'] =
                        $email;

                    $booking['check_in'] =
                        $checkIn;

                    $booking['check_out'] =
                        $checkOut;

                    $booking['adults'] =
                        $adults;

                    $booking['children'] =
                        $children;

                    $booking['room'] =
                        $room;

                    $booking['total'] =
                        $total;

                    $booking['special_request'] =
                        $specialRequest;

                    $booking['booking_status'] =
                        $bookingStatus;

                } else {

                    $error =
                        "Database error: " .
                        $update->error;
                }

                $update->close();
            }
        }
    }
}


/* =====================================================
   DISPLAY VALUES
===================================================== */

$guestName =
    $booking['guest_name'] ?? '';

$phone =
    $booking['phone'] ?? '';

$email =
    $booking['email'] ?? '';

$checkIn =
    $booking['check_in'] ?? '';

$checkOut =
    $booking['check_out'] ?? '';

$adults =
    (int) ($booking['adults'] ?? 1);

$children =
    (int) ($booking['children'] ?? 0);

$currentRoom =
    $booking['room'] ?? '';

$total =
    $booking['total'] ?? 0;

$specialRequest =
    $booking['special_request'] ?? '';

$bookingStatus =
    $booking['booking_status'] ?? 'Pending';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Edit Booking #<?= $bookingId ?> |
    Triple Guest House
</title>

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

body {
    font-family: "Poppins", sans-serif;
    background: #f4f7f5;
    color: #26372e;
}

a {
    text-decoration: none;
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

    background: #08281b;

    color: #fff;

    z-index: 1000;
}

.sidebar-logo {
    padding: 25px;

    border-bottom:
        1px solid rgba(255,255,255,.08);
}

.sidebar-logo img {
    width: 145px;

    max-height: 55px;

    object-fit: contain;
}

.sidebar-title {
    padding: 20px 25px 10px;

    color: #7f998b;

    font-size: 8px;

    text-transform: uppercase;

    letter-spacing: 2px;
}

.sidebar-menu {
    padding: 5px 12px;
}

.sidebar-menu a {
    display: flex;

    align-items: center;

    gap: 14px;

    padding: 13px 15px;

    margin-bottom: 4px;

    color: #b7c9be;

    font-size: 10px;

    border-radius: 5px;

    transition: .3s;
}

.sidebar-menu a i {
    width: 18px;

    text-align: center;
}

.sidebar-menu a:hover {
    background: rgba(255,255,255,.06);

    color: #fff;
}

.sidebar-menu a.active {
    background: #2f8055;

    color: #fff;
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
    height: 75px;

    background: #fff;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 35px;

    box-shadow:
        0 2px 15px rgba(0,0,0,.05);
}

.page-title {
    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 27px;
}

.admin-info {
    display: flex;

    align-items: center;

    gap: 12px;
}

.admin-avatar {
    width: 38px;
    height: 38px;

    border-radius: 50%;

    background: #e8f1eb;

    color: #2f8055;

    display: flex;

    align-items: center;
    justify-content: center;
}

.admin-name {
    color: #405149;

    font-size: 10px;

    font-weight: 600;
}


/* =====================================================
   CONTENT
===================================================== */

.content {
    padding: 35px;
}


/* =====================================================
   PAGE HEADER
===================================================== */

.page-header {
    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 25px;
}

.page-header h2 {
    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 31px;
}

.page-header p {
    color: #87938d;

    font-size: 10px;

    margin-top: 5px;
}


/* =====================================================
   BUTTONS
===================================================== */

.header-actions {
    display: flex;

    gap: 9px;
}

.btn {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 8px;

    padding: 11px 17px;

    border-radius: 4px;

    font-size: 9px;

    font-weight: 600;

    border: none;

    cursor: pointer;

    transition: .3s;
}

.btn-save {
    background: #2f8055;

    color: #fff;
}

.btn-save:hover {
    background: #246c46;
}

.btn-back {
    background: #e9efeb;

    color: #385448;
}

.btn-back:hover {
    background: #dce7e0;
}


/* =====================================================
   FORM CARD
===================================================== */

.form-card {
    max-width: 1000px;

    background: #fff;

    border-radius: 7px;

    box-shadow:
        0 8px 30px rgba(15,45,30,.06);

    overflow: hidden;
}

.form-header {
    padding: 22px 25px;

    border-bottom:
        1px solid #edf1ee;
}

.form-header h3 {
    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 21px;
}

.form-body {
    padding: 28px;
}


/* =====================================================
   ALERTS
===================================================== */

.alert {
    padding: 13px 16px;

    border-radius: 5px;

    font-size: 9px;

    margin-bottom: 22px;
}

.alert-error {
    background: #fae7e7;

    color: #a33b3b;

    border-left: 3px solid #b84747;
}

.alert-success {
    background: #e5f4ea;

    color: #287344;

    border-left: 3px solid #2f8055;
}


/* =====================================================
   FORM GRID
===================================================== */

.form-grid {
    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 21px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;

    color: #526158;

    font-size: 9px;

    font-weight: 600;

    margin-bottom: 8px;
}

.form-group label span {
    color: #b84747;
}

.form-control {
    width: 100%;

    height: 45px;

    padding: 0 13px;

    border: 1px solid #dfe7e2;

    border-radius: 4px;

    background: #fff;

    color: #34473d;

    font-family: "Poppins", sans-serif;

    font-size: 9px;

    outline: none;

    transition: .2s;
}

.form-control:focus {
    border-color: #2f8055;

    box-shadow:
        0 0 0 3px rgba(47,128,85,.08);
}

textarea.form-control {
    height: 110px;

    padding: 12px 13px;

    resize: vertical;
}

select.form-control {
    cursor: pointer;
}


/* =====================================================
   FORM FOOTER
===================================================== */

.form-footer {
    display: flex;

    justify-content: flex-end;

    gap: 10px;

    margin-top: 28px;

    padding-top: 22px;

    border-top:
        1px solid #edf1ee;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 850px) {

    .sidebar {
        width: 70px;
    }

    .sidebar-logo {
        padding: 20px 10px;

        text-align: center;
    }

    .sidebar-logo img {
        width: 48px;
    }

    .sidebar-title,
    .sidebar-menu a span {
        display: none;
    }

    .sidebar-menu a {
        justify-content: center;

        padding: 15px 5px;
    }

    .main {
        margin-left: 70px;
    }

}


@media (max-width: 650px) {

    .content {
        padding: 20px 15px;
    }

    .topbar {
        padding: 0 18px;
    }

    .admin-name {
        display: none;
    }

    .page-header {
        display: block;
    }

    .header-actions {
        margin-top: 15px;
    }

    .form-body {
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar">

    <div class="sidebar-logo">

        <img
            src="../../images/logo.jpeg"
            alt="Triple Guest House"
        >

    </div>


    <div class="sidebar-title">
        Main Menu
    </div>


    <nav class="sidebar-menu">

        <a href="../dashboard.php">

            <i class="fa-solid fa-chart-line"></i>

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

            <i class="fa-solid fa-images"></i>

            <span>Gallery</span>

        </a>


        <a href="../messages/index.php">

            <i class="fa-solid fa-envelope"></i>

            <span>Messages</span>

        </a>


        <a href="../settings.php">

            <i class="fa-solid fa-gear"></i>

            <span>Settings</span>

        </a>


        <a href="../logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </nav>

</aside>



<!-- =====================================================
     MAIN
===================================================== -->

<main class="main">


<header class="topbar">

    <div class="page-title">
        Edit Booking
    </div>


    <div class="admin-info">

        <div class="admin-avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="admin-name">
            Administrator
        </div>

    </div>

</header>



<section class="content">


    <div class="page-header">

        <div>

            <h2>
                Edit Booking #<?= $bookingId ?>
            </h2>

            <p>
                Update the guest reservation information.
            </p>

        </div>


        <div class="header-actions">

            <a
                href="view.php?id=<?= $bookingId ?>"
                class="btn btn-back"
            >

                <i class="fa-solid fa-eye"></i>

                View Booking

            </a>

        </div>

    </div>



    <div class="form-card">


        <div class="form-header">

            <h3>
                Reservation Information
            </h3>

        </div>


        <div class="form-body">


            <?php if ($error !== ""): ?>

                <div class="alert alert-error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <?php if ($success !== ""): ?>

                <div class="alert alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    <?= htmlspecialchars($success) ?>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                action=""
            >


                <div class="form-grid">


                    <!-- GUEST NAME -->

                    <div class="form-group">

                        <label>
                            Guest Name
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="guest_name"
                            class="form-control"
                            value="<?= htmlspecialchars($guestName) ?>"
                            required
                        >

                    </div>


                    <!-- PHONE -->

                    <div class="form-group">

                        <label>
                            Phone
                            <span>*</span>
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?= htmlspecialchars($phone) ?>"
                            required
                        >

                    </div>


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($email) ?>"
                        >

                    </div>


                    <!-- ROOM -->

                    <div class="form-group">

                        <label>
                            Room
                            <span>*</span>
                        </label>

                        <select
                            name="room"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Select Room
                            </option>


                            <?php foreach ($rooms as $room): ?>

                                <option
                                    value="<?= (int) $room['id'] ?>"
                                    <?= ((string) $currentRoom === (string) $room['id']) ? 'selected' : '' ?>
                                >

                                    <?= htmlspecialchars(
                                        $room['room_name']
                                    ) ?>

                                    -
                                    <?= number_format(
                                        (float) $room['price']
                                    ) ?>
                                    RWF

                                </option>

                            <?php endforeach; ?>


                        </select>

                    </div>


                    <!-- CHECK IN -->

                    <div class="form-group">

                        <label>
                            Check-in
                            <span>*</span>
                        </label>

                        <input
                            type="date"
                            name="check_in"
                            class="form-control"
                            value="<?= htmlspecialchars($checkIn) ?>"
                            required
                        >

                    </div>


                    <!-- CHECK OUT -->

                    <div class="form-group">

                        <label>
                            Check-out
                            <span>*</span>
                        </label>

                        <input
                            type="date"
                            name="check_out"
                            class="form-control"
                            value="<?= htmlspecialchars($checkOut) ?>"
                            required
                        >

                    </div>


                    <!-- ADULTS -->

                    <div class="form-group">

                        <label>
                            Adults
                            <span>*</span>
                        </label>

                        <input
                            type="number"
                            name="adults"
                            class="form-control"
                            min="1"
                            value="<?= $adults ?>"
                            required
                        >

                    </div>


                    <!-- CHILDREN -->

                    <div class="form-group">

                        <label>
                            Children
                        </label>

                        <input
                            type="number"
                            name="children"
                            class="form-control"
                            min="0"
                            value="<?= $children ?>"
                        >

                    </div>


                    <!-- TOTAL -->

                    <div class="form-group">

                        <label>
                            Total
                        </label>

                        <input
                            type="number"
                            name="total"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="<?= htmlspecialchars($total) ?>"
                        >

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label>
                            Booking Status
                            <span>*</span>
                        </label>

                        <select
                            name="booking_status"
                            class="form-control"
                            required
                        >

                            <?php
                            $statuses = [
                                'Pending',
                                'Confirmed',
                                'Completed',
                                'Cancelled'
                            ];
                            ?>

                            <?php foreach ($statuses as $status): ?>

                                <option
                                    value="<?= $status ?>"
                                    <?= strtolower($bookingStatus) === strtolower($status) ? 'selected' : '' ?>
                                >

                                    <?= $status ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- SPECIAL REQUEST -->

                    <div class="form-group full">

                        <label>
                            Special Request
                        </label>

                        <textarea
                            name="special_request"
                            class="form-control"
                            placeholder="Guest special request..."
                        ><?= htmlspecialchars($specialRequest) ?></textarea>

                    </div>


                </div>



                <!-- FORM FOOTER -->

                <div class="form-footer">

                    <a
                        href="index.php"
                        class="btn btn-back"
                    >

                        <i class="fa-solid fa-xmark"></i>

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="btn btn-save"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Changes

                    </button>

                </div>


            </form>


        </div>

    </div>


</section>

</main>


</body>

</html>
```
