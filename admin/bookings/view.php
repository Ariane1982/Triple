
<?php
session_start();

require_once "../../includes/db.php";

/*
|--------------------------------------------------------------------------
| CHECK LOGIN
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET BOOKING ID
|--------------------------------------------------------------------------
*/
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET BOOKING
|--------------------------------------------------------------------------
*/
$sql = "SELECT * FROM bookings WHERE id = ? LIMIT 1";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit;
}

$booking = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| VALUES
|--------------------------------------------------------------------------
*/
$guestName = htmlspecialchars($booking['guest_name'] ?? '');
$guestPhone = htmlspecialchars($booking['guest_phone'] ?? '');
$guestEmail = htmlspecialchars($booking['guest_email'] ?? '');

$checkIn = htmlspecialchars($booking['check_in'] ?? '');
$checkOut = htmlspecialchars($booking['check_out'] ?? '');

$adults = (int)($booking['adults'] ?? 0);
$children = (int)($booking['children'] ?? 0);

$roomId = (int)($booking['room_id'] ?? 0);

$specialRequest = htmlspecialchars(
    $booking['special_request'] ?? ''
);

$status = $booking['status'] ?? 'pending';

$totalAmount = (float)($booking['total_amount'] ?? 0);

$createdAt = $booking['created_at'] ?? '';


/*
|--------------------------------------------------------------------------
| ROOM INFORMATION
|--------------------------------------------------------------------------
*/
$roomName = "Room #" . $roomId;
$roomPrice = 0;

if ($roomId > 0) {

    $roomStmt = $conn->prepare(
        "SELECT room_name, price FROM rooms WHERE id = ? LIMIT 1"
    );

    if ($roomStmt) {

        $roomStmt->bind_param("i", $roomId);
        $roomStmt->execute();

        $roomResult = $roomStmt->get_result();

        if ($roomResult->num_rows > 0) {

            $room = $roomResult->fetch_assoc();

            $roomName = $room['room_name'];
            $roomPrice = (float)$room['price'];
        }

        $roomStmt->close();
    }
}


/*
|--------------------------------------------------------------------------
| FORMAT DATE
|--------------------------------------------------------------------------
*/
function formatDateValue($date)
{
    if (!$date) {
        return "—";
    }

    return date("d M Y", strtotime($date));
}


/*
|--------------------------------------------------------------------------
| FORMAT MONEY
|--------------------------------------------------------------------------
*/
function formatMoney($amount)
{
    return number_format(
        (float)$amount,
        0,
        '.',
        ','
    ) . " RWF";
}


/*
|--------------------------------------------------------------------------
| CALCULATE NIGHTS
|--------------------------------------------------------------------------
*/
$nights = 0;

if (!empty($checkIn) && !empty($checkOut)) {

    $start = strtotime($checkIn);
    $end = strtotime($checkOut);

    if ($start && $end && $end > $start) {

        $nights = (int)(
            ($end - $start) / 86400
        );
    }
}


/*
|--------------------------------------------------------------------------
| STATUS CLASS
|--------------------------------------------------------------------------
*/
$statusClass = strtolower($status);

if (!in_array(
    $statusClass,
    ['pending', 'confirmed', 'cancelled', 'completed']
)) {
    $statusClass = 'pending';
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

    <title>
        Booking #<?= $id ?> | Triple Guest House Admin
    </title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: #f6f3ee;
            color: #252525;
        }

        a {
            text-decoration: none;
        }

        .page {
            min-height: 100vh;
            padding: 35px;
        }

        .topbar {
            max-width: 1200px;
            margin: 0 auto 28px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;

            padding: 11px 18px;

            border-radius: 8px;

            background: #fff;
            color: #333;

            border: 1px solid #e5e0d8;

            font-size: 13px;
            font-weight: 500;

            transition: .2s;
        }

        .back-btn:hover {
            background: #1d1d1d;
            color: #fff;
        }

        .page-title h1 {
            font-family: "Playfair Display", serif;
            font-size: 30px;
            color: #1b1b1b;
        }

        .page-title p {
            color: #8a857d;
            font-size: 13px;
            margin-top: 4px;
        }

        .booking-id {
            background: #1d1d1d;
            color: #fff;

            padding: 10px 16px;
            border-radius: 8px;

            font-size: 13px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .grid {
            display: grid;

            grid-template-columns:
                minmax(0, 1fr)
                350px;

            gap: 25px;
        }

        .card {
            background: #fff;

            border: 1px solid #e8e2da;

            border-radius: 14px;

            padding: 28px;

            box-shadow:
                0 8px 30px rgba(0,0,0,.04);
        }

        .card + .card {
            margin-top: 20px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 25px;
            padding-bottom: 18px;

            border-bottom: 1px solid #eee9e2;
        }

        .card-heading h2 {
            font-family: "Playfair Display", serif;

            font-size: 21px;
            color: #1d1d1d;
        }

        .card-heading span {
            font-size: 11px;
            color: #9a948b;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .info-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 22px;
        }

        .info-item label {
            display: block;

            font-size: 11px;
            text-transform: uppercase;

            letter-spacing: 1px;

            color: #99928a;

            margin-bottom: 7px;
        }

        .info-item strong {
            display: block;

            color: #242424;

            font-size: 14px;

            font-weight: 600;

            word-break: break-word;
        }

        .info-item p {
            font-size: 14px;
            color: #444;
            line-height: 1.7;
        }

        .guest-icon {
            width: 45px;
            height: 45px;

            border-radius: 50%;

            background: #f0ebe4;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #806b51;

            margin-bottom: 12px;
        }

        .room-box {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            padding: 20px;

            background: #f8f6f2;

            border-radius: 10px;
        }

        .room-name {
            font-family: "Playfair Display", serif;
            font-size: 20px;
            color: #222;
        }

        .room-number {
            color: #938b80;
            font-size: 12px;
            margin-top: 5px;
        }

        .room-price {
            text-align: right;
        }

        .room-price strong {
            display: block;
            font-size: 17px;
            color: #222;
        }

        .room-price small {
            color: #999;
            font-size: 11px;
        }

        .dates {
            display: grid;

            grid-template-columns: 1fr 40px 1fr;

            align-items: center;

            gap: 10px;
        }

        .date-box {
            background: #f8f6f2;

            border-radius: 10px;

            padding: 18px;
        }

        .date-box span {
            display: block;

            font-size: 10px;

            text-transform: uppercase;

            letter-spacing: 1px;

            color: #999;
        }

        .date-box strong {
            display: block;

            margin-top: 7px;

            font-family: "Playfair Display", serif;

            font-size: 18px;
        }

        .date-arrow {
            width: 35px;
            height: 35px;

            border-radius: 50%;

            background: #1d1d1d;

            color: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 12px;
        }

        .guest-count {
            display: flex;

            gap: 12px;

            flex-wrap: wrap;
        }

        .guest-count span {
            padding: 9px 13px;

            background: #f5f2ed;

            border-radius: 7px;

            font-size: 12px;

            color: #555;
        }

        .request {
            background: #faf8f5;

            border-left: 3px solid #9b8365;

            padding: 17px;

            border-radius: 7px;

            color: #555;

            line-height: 1.8;

            font-size: 13px;
        }

        .status {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 8px 13px;

            border-radius: 30px;

            font-size: 11px;

            font-weight: 600;

            text-transform: capitalize;
        }

        .status.pending {
            background: #fff4d6;
            color: #956f12;
        }

        .status.confirmed {
            background: #e5f6ec;
            color: #267348;
        }

        .status.cancelled {
            background: #fde8e8;
            color: #b33a3a;
        }

        .status.completed {
            background: #e9edf5;
            color: #465b7c;
        }

        .summary-card {
            background: #1d1d1d;

            color: #fff;

            border-radius: 14px;

            padding: 28px;

            position: sticky;
            top: 25px;
        }

        .summary-label {
            color: #aaa;

            text-transform: uppercase;

            font-size: 10px;

            letter-spacing: 2px;
        }

        .summary-card h2 {
            font-family: "Playfair Display", serif;

            font-size: 25px;

            margin-top: 6px;
        }

        .summary-line {
            display: flex;

            justify-content: space-between;

            gap: 20px;

            padding: 15px 0;

            border-bottom: 1px solid rgba(255,255,255,.1);

            font-size: 12px;
        }

        .summary-line span:first-child {
            color: #aaa;
        }

        .summary-line span:last-child {
            text-align: right;
        }

        .total {
            margin-top: 25px;

            padding-top: 20px;

            border-top: 1px solid rgba(255,255,255,.15);
        }

        .total small {
            color: #aaa;

            text-transform: uppercase;

            font-size: 10px;

            letter-spacing: 1.5px;
        }

        .total strong {
            display: block;

            font-family: "Playfair Display", serif;

            font-size: 30px;

            margin-top: 5px;

            color: #fff;
        }

        .created {
            margin-top: 20px;

            color: #888;

            font-size: 10px;

            line-height: 1.6;
        }

        .actions {
            margin-top: 20px;

            display: grid;

            grid-template-columns: 1fr;

            gap: 10px;
        }

        .action-btn {
            display: flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            border: 0;

            border-radius: 8px;

            padding: 12px;

            font-family: "Poppins", sans-serif;

            font-size: 12px;

            cursor: pointer;
        }

        .print-btn {
            background: #fff;
            color: #222;
        }

        .back-dark {
            background: rgba(255,255,255,.08);
            color: #ddd;
        }

        @media print {

            body {
                background: #fff;
            }

            .page {
                padding: 0;
            }

            .topbar {
                display: none;
            }

            .summary-card {
                position: static;
                background: #fff;
                color: #111;
                border: 1px solid #ddd;
            }

            .summary-card h2,
            .total strong {
                color: #111;
            }

            .summary-line {
                border-color: #ddd;
            }

            .summary-line span:first-child,
            .summary-label,
            .created {
                color: #777;
            }

            .actions {
                display: none;
            }

        }

        @media (max-width: 900px) {

            .grid {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }

        }

        @media (max-width: 600px) {

            .page {
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .booking-id {
                align-self: flex-start;
            }

            .card {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .dates {
                grid-template-columns: 1fr;
            }

            .date-arrow {
                display: none;
            }

            .room-box {
                align-items: flex-start;
                flex-direction: column;
            }

            .room-price {
                text-align: left;
            }

        }

    </style>

</head>

<body>

<div class="page">

    <!-- TOP BAR -->

    <div class="topbar">

        <a
            href="index.php"
            class="back-btn"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Back to Bookings
        </a>

        <div class="page-title">

            <h1>
                Booking Details
            </h1>

            <p>
                Review reservation information
            </p>

        </div>

        <div class="booking-id">

            Booking #<?= $id ?>

        </div>

    </div>


    <div class="container">

        <div class="grid">


            <!-- LEFT -->

            <main>


                <!-- GUEST -->

                <div class="card">

                    <div class="card-heading">

                        <div>

                            <span>
                                Reservation
                            </span>

                            <h2>
                                Guest Information
                            </h2>

                        </div>

                        <div class="guest-icon">

                            <i class="fa-solid fa-user"></i>

                        </div>

                    </div>


                    <div class="info-grid">

                        <div class="info-item">

                            <label>
                                Full Name
                            </label>

                            <strong>
                                <?= $guestName ?>
                            </strong>

                        </div>


                        <div class="info-item">

                            <label>
                                Phone Number
                            </label>

                            <strong>
                                <?= $guestPhone ?: '—' ?>
                            </strong>

                        </div>


                        <div class="info-item">

                            <label>
                                Email Address
                            </label>

                            <strong>
                                <?= $guestEmail ?: '—' ?>
                            </strong>

                        </div>

                    </div>

                </div>


                <!-- STAY -->

                <div class="card">

                    <div class="card-heading">

                        <div>

                            <span>
                                Stay
                            </span>

                            <h2>
                                Reservation Dates
                            </h2>

                        </div>

                        <span>
                            <?= $nights ?> night<?= $nights == 1 ? '' : 's' ?>
                        </span>

                    </div>


                    <div class="dates">

                        <div class="date-box">

                            <span>
                                Check-In
                            </span>

                            <strong>
                                <?= formatDateValue($checkIn) ?>
                            </strong>

                        </div>


                        <div class="date-arrow">

                            <i class="fa-solid fa-arrow-right"></i>

                        </div>


                        <div class="date-box">

                            <span>
                                Check-Out
                            </span>

                            <strong>
                                <?= formatDateValue($checkOut) ?>
                            </strong>

                        </div>

                    </div>

                </div>


                <!-- GUEST COUNT -->

                <div class="card">

                    <div class="card-heading">

                        <div>

                            <span>
                                Occupancy
                            </span>

                            <h2>
                                Guests
                            </h2>

                        </div>

                    </div>


                    <div class="guest-count">

                        <span>

                            <i class="fa-solid fa-user"></i>

                            <?= $adults ?>
                            Adult<?= $adults == 1 ? '' : 's' ?>

                        </span>


                        <span>

                            <i class="fa-solid fa-child"></i>

                            <?= $children ?>
                            Child<?= $children == 1 ? '' : 'ren' ?>

                        </span>

                    </div>

                </div>


                <!-- ROOM -->

                <div class="card">

                    <div class="card-heading">

                        <div>

                            <span>
                                Accommodation
                            </span>

                            <h2>
                                Selected Room
                            </h2>

                        </div>

                    </div>


                    <div class="room-box">

                        <div>

                            <div class="room-name">

                                <?= htmlspecialchars($roomName) ?>

                            </div>

                            <div class="room-number">

                                Room ID:
                                <?= $roomId ?>

                            </div>

                        </div>


                        <div class="room-price">

                            <strong>
                                <?= formatMoney($roomPrice) ?>
                            </strong>

                            <small>
                                per night
                            </small>

                        </div>

                    </div>

                </div>


                <!-- SPECIAL REQUEST -->

                <div class="card">

                    <div class="card-heading">

                        <div>

                            <span>
                                Guest Message
                            </span>

                            <h2>
                                Special Request
                            </h2>

                        </div>

                    </div>


                    <div class="request">

                        <?=
                            $specialRequest
                            ?: "No special request was provided."
                        ?>

                    </div>

                </div>

            </main>


            <!-- RIGHT SUMMARY -->

            <aside class="summary-card">

                <span class="summary-label">
                    Triple Guest House
                </span>

                <h2>
                    Reservation Summary
                </h2>


                <div class="summary-line">

                    <span>
                        Booking
                    </span>

                    <span>
                        #<?= $id ?>
                    </span>

                </div>


                <div class="summary-line">

                    <span>
                        Guest
                    </span>

                    <span>
                        <?= $guestName ?>
                    </span>

                </div>


                <div class="summary-line">

                    <span>
                        Room
                    </span>

                    <span>
                        <?= htmlspecialchars($roomName) ?>
                    </span>

                </div>


                <div class="summary-line">

                    <span>
                        Nights
                    </span>

                    <span>
                        <?= $nights ?>
                    </span>

                </div>


                <div class="summary-line">

                    <span>
                        Guests
                    </span>

                    <span>
                        <?= $adults ?> Adult<?= $adults == 1 ? '' : 's' ?>
                        <?php if ($children > 0): ?>
                            + <?= $children ?>
                            Child<?= $children == 1 ? '' : 'ren' ?>
                        <?php endif; ?>
                    </span>

                </div>


                <div class="summary-line">

                    <span>
                        Status
                    </span>

                    <span>

                        <span class="status <?= $statusClass ?>">

                            <i class="fa-solid fa-circle"></i>

                            <?= htmlspecialchars($status) ?>

                        </span>

                    </span>

                </div>


                <div class="total">

                    <small>
                        Total Amount
                    </small>

                    <strong>
                        <?= formatMoney($totalAmount) ?>
                    </strong>

                </div>


                <?php if ($createdAt): ?>

                    <div class="created">

                        <i class="fa-regular fa-clock"></i>

                        Booking created:
                        <?= formatDateValue($createdAt) ?>

                        <?= date("H:i", strtotime($createdAt)) ?>

                    </div>

                <?php endif; ?>


                <div class="actions">

                    <button
                        type="button"
                        class="action-btn print-btn"
                        onclick="window.print()"
                    >

                        <i class="fa-solid fa-print"></i>

                        Print Booking

                    </button>


                    <a
                        href="index.php"
                        class="action-btn back-dark"
                    >

                        <i class="fa-solid fa-arrow-left"></i>

                        Back to Bookings

                    </a>

                </div>

            </aside>

        </div>

    </div>

</div>

</body>

</html>

