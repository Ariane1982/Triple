
<?php

require_once "includes/db.php";

/*
|--------------------------------------------------------------------------
| BOOKING MESSAGE
|--------------------------------------------------------------------------
*/

$bookingSuccess = "";
$bookingError = "";

$bookingId = null;


/*
|--------------------------------------------------------------------------
| LOAD AVAILABLE ROOMS
|--------------------------------------------------------------------------
*/

$rooms = [];

$roomSql = "
    SELECT
        id,
        room_name,
        description,
        price,
        image,
        status
    FROM rooms
    WHERE status = 'available'
    ORDER BY id ASC
";

$roomResult = $conn->query($roomSql);

if ($roomResult) {

    while ($row = $roomResult->fetch_assoc()) {

        $rooms[] = $row;
    }
}


/*
|--------------------------------------------------------------------------
| LOAD SERVICES
|--------------------------------------------------------------------------
|
| We first try status = active.
| If your services table uses another status value,
| we fall back to loading all services.
|
*/

$services = [];

$serviceSql = "
    SELECT
        id,
        service_name,
        description,
        price,
        image,
        status
    FROM services
    WHERE status = 'active'
    ORDER BY id ASC
";

$serviceResult = $conn->query($serviceSql);

if (!$serviceResult) {

    $serviceSql = "
        SELECT
            id,
            service_name,
            description,
            price,
            image,
            status
        FROM services
        ORDER BY id ASC
    ";

    $serviceResult = $conn->query($serviceSql);
}

if ($serviceResult) {

    while ($row = $serviceResult->fetch_assoc()) {

        $services[] = $row;
    }
}


/*
|--------------------------------------------------------------------------
| PROCESS BOOKING
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $guestName =
        trim($_POST["guest_name"] ?? "");

    $guestPhone =
        trim($_POST["guest_phone"] ?? "");

    $guestEmail =
        trim($_POST["guest_email"] ?? "");

    $guestCountry =
        trim($_POST["guest_country"] ?? "");

    $checkIn =
        $_POST["check_in"] ?? "";

    $checkOut =
        $_POST["check_out"] ?? "";

    $adults =
        (int)($_POST["adults"] ?? 1);

    $children =
        (int)($_POST["children"] ?? 0);

    $roomId =
        (int)($_POST["room_id"] ?? 0);

    $specialRequest =
        trim($_POST["special_request"] ?? "");

    $selectedServices =
        $_POST["services"] ?? [];


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        $guestName === "" ||
        $guestPhone === "" ||
        $checkIn === "" ||
        $checkOut === "" ||
        $roomId <= 0
    ) {

        $bookingError =
            "Please complete all required fields.";

    } elseif ($checkOut <= $checkIn) {

        $bookingError =
            "Check-out must be after check-in.";

    } elseif ($adults < 1) {

        $bookingError =
            "At least one adult is required.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | FIND ROOM
        |--------------------------------------------------------------------------
        */

        $roomStmt = $conn->prepare("
            SELECT
                id,
                room_name,
                price
            FROM rooms
            WHERE id = ?
            AND status = 'available'
            LIMIT 1
        ");

        if (!$roomStmt) {

            $bookingError =
                "Unable to check the selected room.";

        } else {

            $roomStmt->bind_param(
                "i",
                $roomId
            );

            $roomStmt->execute();

            $roomData =
                $roomStmt->get_result();


            if ($roomData->num_rows === 0) {

                $bookingError =
                    "The selected room is no longer available.";

            } else {

                $selectedRoom =
                    $roomData->fetch_assoc();


                $roomPrice =
                    (float)$selectedRoom["price"];


                /*
                |--------------------------------------------------------------------------
                | CALCULATE NIGHTS
                |--------------------------------------------------------------------------
                */

                try {

                    $startDate =
                        new DateTime($checkIn);

                    $endDate =
                        new DateTime($checkOut);

                    $nights =
                        $startDate->diff($endDate)->days;

                } catch (Exception $e) {

                    $nights = 0;
                }


                if ($nights <= 0) {

                    $bookingError =
                        "Please select valid check-in and check-out dates.";

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | ROOM TOTAL
                    |--------------------------------------------------------------------------
                    */

                    $roomTotal =
                        $roomPrice * $nights;


                    /*
                    |--------------------------------------------------------------------------
                    | SERVICES
                    |--------------------------------------------------------------------------
                    */

                    $serviceTotal = 0;

                    $validServices = [];


                    if (is_array($selectedServices)) {

                        foreach ($selectedServices as $serviceId) {

                            $serviceId =
                                (int)$serviceId;

                            if ($serviceId <= 0) {
                                continue;
                            }


                            $serviceStmt =
                                $conn->prepare("
                                    SELECT
                                        id,
                                        service_name,
                                        price
                                    FROM services
                                    WHERE id = ?
                                    LIMIT 1
                                ");

                            if (!$serviceStmt) {
                                continue;
                            }


                            $serviceStmt->bind_param(
                                "i",
                                $serviceId
                            );

                            $serviceStmt->execute();

                            $serviceData =
                                $serviceStmt->get_result();


                            if (
                                $serviceData &&
                                $serviceData->num_rows > 0
                            ) {

                                $serviceRow =
                                    $serviceData->fetch_assoc();


                                $serviceTotal +=
                                    (float)$serviceRow["price"];


                                $validServices[] = [
                                    "id" =>
                                        (int)$serviceRow["id"],

                                    "name" =>
                                        $serviceRow["service_name"],

                                    "price" =>
                                        (float)$serviceRow["price"]
                                ];
                            }


                            $serviceStmt->close();
                        }
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL AMOUNT
                    |--------------------------------------------------------------------------
                    */

                    $totalAmount =
                        $roomTotal +
                        $serviceTotal;


                    /*
                    |--------------------------------------------------------------------------
                    | COUNTRY
                    |--------------------------------------------------------------------------
                    |
                    | Your bookings table does not have a country column.
                    | We therefore preserve the country inside special_request
                    | so it is not lost.
                    |
                    */

                    $finalSpecialRequest =
                        $specialRequest;


                    if ($guestCountry !== "") {

                        $countryText =
                            "Country: " .
                            $guestCountry;

                        if ($finalSpecialRequest !== "") {

                            $finalSpecialRequest =
                                $countryText .
                                "\n\nSpecial Request:\n" .
                                $finalSpecialRequest;

                        } else {

                            $finalSpecialRequest =
                                $countryText;
                        }
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | DATABASE TRANSACTION
                    |--------------------------------------------------------------------------
                    */

                    $conn->begin_transaction();


                    try {

                        /*
                        |--------------------------------------------------------------------------
                        | INSERT BOOKING
                        |--------------------------------------------------------------------------
                        */

                        $bookingStmt =
                            $conn->prepare("
                                INSERT INTO bookings
                                (
                                    guest_name,
                                    guest_phone,
                                    guest_email,
                                    check_in,
                                    check_out,
                                    adults,
                                    children,
                                    room_id,
                                    special_request,
                                    status,
                                    total_amount
                                )
                                VALUES
                                (
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    ?,
                                    'pending',
                                    ?
                                )
                            ");


                        if (!$bookingStmt) {

                            throw new Exception(
                                "Could not prepare booking."
                            );
                        }


                        $bookingStmt->bind_param(
                            "sssssiiisd",
                            $guestName,
                            $guestPhone,
                            $guestEmail,
                            $checkIn,
                            $checkOut,
                            $adults,
                            $children,
                            $roomId,
                            $finalSpecialRequest,
                            $totalAmount
                        );


                        if (!$bookingStmt->execute()) {

                            throw new Exception(
                                "Could not save booking."
                            );
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | GET BOOKING ID
                        |--------------------------------------------------------------------------
                        */

                        $bookingId =
                            $conn->insert_id;


                        $bookingStmt->close();


                        /*
                        |--------------------------------------------------------------------------
                        | SAVE BOOKING SERVICES
                        |--------------------------------------------------------------------------
                        */

                        if (!empty($validServices)) {

                            $bookingServiceStmt =
                                $conn->prepare("
                                    INSERT INTO booking_services
                                    (
                                        booking_id,
                                        service_id
                                    )
                                    VALUES
                                    (
                                        ?,
                                        ?
                                    )
                                ");


                            if (!$bookingServiceStmt) {

                                throw new Exception(
                                    "Could not prepare booking services."
                                );
                            }


                            foreach ($validServices as $service) {

                                $serviceId =
                                    $service["id"];


                                $bookingServiceStmt->bind_param(
                                    "ii",
                                    $bookingId,
                                    $serviceId
                                );


                                if (
                                    !$bookingServiceStmt->execute()
                                ) {

                                    throw new Exception(
                                        "Could not save selected service."
                                    );
                                }
                            }


                            $bookingServiceStmt->close();
                        }


                        /*
                        |--------------------------------------------------------------------------
                        | COMMIT
                        |--------------------------------------------------------------------------
                        */

                        $conn->commit();


                        /*
                        |--------------------------------------------------------------------------
                        | SUCCESS MESSAGE
                        |--------------------------------------------------------------------------
                        */

                        $reference =
                            "TRIPLE-" .
                            str_pad(
                                $bookingId,
                                5,
                                "0",
                                STR_PAD_LEFT
                            );


                        $bookingSuccess =
                            "Your booking request has been submitted successfully. " .
                            "Your booking reference is " .
                            $reference . ".";


                        /*
                        |--------------------------------------------------------------------------
                        | RESET FORM VALUES
                        |--------------------------------------------------------------------------
                        */

                        $_POST = [];


                    } catch (Exception $e) {

                        $conn->rollback();

                        $bookingError =
                            "Database error: " .
                            $e->getMessage();
                    }
                }
            }


            $roomStmt->close();
        }
    }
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
    Book Your Stay | Triple Guest House
</title>

<meta
    name="description"
    content="Book your stay at Triple Guest House and enjoy comfortable accommodation, sauna and massage services."
>


<!-- =====================================================
     GOOGLE FONTS
===================================================== -->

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


<!-- =====================================================
     FONT AWESOME
===================================================== -->

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<!-- =====================================================
     BOOKING CSS
===================================================== -->

<link
    rel="stylesheet"
    href="css/booking.css"
>


<style>

/* =====================================================
   DATABASE BOOKING ALERTS
===================================================== */

.booking-alert-wrapper {

    width: min(1180px, 92%);

    margin: 30px auto 0;

}

.booking-alert {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 17px 20px;

    font-size: 12px;

    line-height: 1.6;

}

.booking-alert.success {

    background: #edf7f0;

    border: 1px solid #cfe5d5;

    color: #245c42;

}

.booking-alert.error {

    background: #fff1f1;

    border: 1px solid #edcccc;

    color: #9b4545;

}

.booking-alert i {

    font-size: 16px;

}


/* =====================================================
   ROOM DATABASE LABEL
===================================================== */

.room-db-note {

    display: block;

    margin-top: 6px;

    color: #8a948e;

    font-size: 9px;

}


/* =====================================================
   NO DATA
===================================================== */

.no-data {

    padding: 25px;

    background: #f7f8f5;

    border: 1px solid #e4e7e2;

    color: #7d8982;

    font-size: 11px;

    text-align: center;

}


/* =====================================================
   SUCCESS STATE
===================================================== */

.booking-success-reference {

    margin-top: 7px;

    font-weight: 600;

    color: #245c42;

}


/* =====================================================
   DISABLED BOOKING
===================================================== */

.book-button:disabled {

    opacity: .55;

    cursor: not-allowed;

}


/* =====================================================
   MOBILE ROOM PRICE
===================================================== */

@media (max-width: 650px) {

    .room-price {

        text-align: left !important;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<?php require_once "includes/navbar.php"; ?>


<!-- =====================================================
     HERO
===================================================== -->

<section class="booking-hero">

    <div class="booking-hero-content">

        <div class="hero-label">
            TRIPLE GUEST HOUSE
        </div>

        <h1>
            Reserve Your Stay
        </h1>

        <p>
            Choose your room, select your wellness
            experience and let us prepare a comfortable
            stay designed around you.
        </p>

    </div>

</section>


<!-- =====================================================
     DATABASE MESSAGE
===================================================== -->

<?php if ($bookingSuccess !== ""): ?>

<div class="booking-alert-wrapper">

    <div class="booking-alert success">

        <i class="fa-solid fa-circle-check"></i>

        <div>

            <?= htmlspecialchars($bookingSuccess) ?>

        </div>

    </div>

</div>

<?php endif; ?>


<?php if ($bookingError !== ""): ?>

<div class="booking-alert-wrapper">

    <div class="booking-alert error">

        <i class="fa-solid fa-circle-exclamation"></i>

        <div>

            <?= htmlspecialchars($bookingError) ?>

        </div>

    </div>

</div>

<?php endif; ?>


<!-- =====================================================
     BOOKING SECTION
===================================================== -->

<section class="booking-section">

    <div class="container">

        <div class="booking-layout">


            <!-- =================================================
                 BOOKING FORM
            ================================================= -->

            <div class="booking-card">

                <div class="card-heading">

                    <small>
                        RESERVATION
                    </small>

                    <h2>
                        Plan Your Stay
                    </h2>

                </div>


                <form
                    method="POST"
                    action="booking.php"
                    id="bookingForm"
                >


                    <!-- =================================================
                         01 GUEST INFORMATION
                    ================================================= -->

                    <div class="form-section">

                        <h3 class="form-section-title">

                            <span>
                                01
                            </span>

                            Guest Information

                        </h3>


                        <div class="form-grid">


                            <!-- FULL NAME -->

                            <div class="form-group">

                                <label for="guestName">

                                    Full Name *

                                </label>

                                <input
                                    type="text"
                                    id="guestName"
                                    name="guest_name"
                                    placeholder="Your full name"
                                    value="<?= htmlspecialchars($_POST["guest_name"] ?? "") ?>"
                                    required
                                >

                            </div>


                            <!-- PHONE -->

                            <div class="form-group">

                                <label for="guestPhone">

                                    Phone Number *

                                </label>

                                <input
                                    type="tel"
                                    id="guestPhone"
                                    name="guest_phone"
                                    placeholder="+250..."
                                    value="<?= htmlspecialchars($_POST["guest_phone"] ?? "") ?>"
                                    required
                                >

                            </div>


                            <!-- EMAIL -->

                            <div class="form-group">

                                <label for="guestEmail">

                                    Email Address

                                </label>

                                <input
                                    type="email"
                                    id="guestEmail"
                                    name="guest_email"
                                    placeholder="your@email.com"
                                    value="<?= htmlspecialchars($_POST["guest_email"] ?? "") ?>"
                                >

                            </div>


                            <!-- COUNTRY -->

                            <div class="form-group">

                                <label for="guestCountry">

                                    Country

                                </label>

                                <input
                                    type="text"
                                    id="guestCountry"
                                    name="guest_country"
                                    placeholder="Your country"
                                    value="<?= htmlspecialchars($_POST["guest_country"] ?? "") ?>"
                                >

                            </div>


                        </div>

                    </div>


                    <!-- =================================================
                         02 STAY DETAILS
                    ================================================= -->

                    <div class="form-section">

                        <h3 class="form-section-title">

                            <span>
                                02
                            </span>

                            Stay Details

                        </h3>


                        <div class="form-grid">


                            <!-- CHECK IN -->

                            <div class="form-group">

                                <label for="checkIn">

                                    Check-In *

                                </label>

                                <input
                                    type="date"
                                    id="checkIn"
                                    name="check_in"
                                    value="<?= htmlspecialchars($_POST["check_in"] ?? "") ?>"
                                    required
                                >

                            </div>


                            <!-- CHECK OUT -->

                            <div class="form-group">

                                <label for="checkOut">

                                    Check-Out *

                                </label>

                                <input
                                    type="date"
                                    id="checkOut"
                                    name="check_out"
                                    value="<?= htmlspecialchars($_POST["check_out"] ?? "") ?>"
                                    required
                                >

                            </div>


                            <!-- ADULTS -->

                            <div class="form-group">

                                <label for="adults">

                                    Adults

                                </label>

                                <select
                                    id="adults"
                                    name="adults"
                                >

                                    <option value="1"
                                        <?= ($_POST["adults"] ?? "2") == "1" ? "selected" : "" ?>>
                                        1 Adult
                                    </option>

                                    <option value="2"
                                        <?= ($_POST["adults"] ?? "2") == "2" ? "selected" : "" ?>>
                                        2 Adults
                                    </option>

                                    <option value="3"
                                        <?= ($_POST["adults"] ?? "") == "3" ? "selected" : "" ?>>
                                        3 Adults
                                    </option>

                                    <option value="4"
                                        <?= ($_POST["adults"] ?? "") == "4" ? "selected" : "" ?>>
                                        4 Adults
                                    </option>

                                    <option value="5"
                                        <?= ($_POST["adults"] ?? "") == "5" ? "selected" : "" ?>>
                                        5 Adults
                                    </option>

                                    <option value="6"
                                        <?= ($_POST["adults"] ?? "") == "6" ? "selected" : "" ?>>
                                        6 Adults
                                    </option>

                                </select>

                            </div>


                            <!-- CHILDREN -->

                            <div class="form-group">

                                <label for="children">

                                    Children

                                </label>

                                <select
                                    id="children"
                                    name="children"
                                >

                                    <option value="0"
                                        <?= ($_POST["children"] ?? "0") == "0" ? "selected" : "" ?>>
                                        No Children
                                    </option>

                                    <option value="1"
                                        <?= ($_POST["children"] ?? "") == "1" ? "selected" : "" ?>>
                                        1 Child
                                    </option>

                                    <option value="2"
                                        <?= ($_POST["children"] ?? "") == "2" ? "selected" : "" ?>>
                                        2 Children
                                    </option>

                                    <option value="3"
                                        <?= ($_POST["children"] ?? "") == "3" ? "selected" : "" ?>>
                                        3 Children
                                    </option>

                                    <option value="4"
                                        <?= ($_POST["children"] ?? "") == "4" ? "selected" : "" ?>>
                                        4 Children
                                    </option>

                                </select>

                            </div>


                        </div>

                    </div>


                    <!-- =================================================
                         03 ROOM
                    ================================================= -->

                    <div class="form-section">

                        <h3 class="form-section-title">

                            <span>
                                03
                            </span>

                            Choose Your Room

                        </h3>


                        <div class="rooms">


                            <?php if (empty($rooms)): ?>

                                <div class="no-data">

                                    <i class="fa-solid fa-bed"></i>

                                    <br><br>

                                    No rooms are currently available.

                                </div>

                            <?php else: ?>


                                <?php foreach ($rooms as $index => $room): ?>


                                    <?php

                                    $roomImage =
                                        !empty($room["image"])
                                        ? $room["image"]
                                        : "images/default-room.jpg";

                                    ?>


                                    <div class="room-option">

                                        <input
                                            type="radio"
                                            name="room_id"
                                            id="room<?= (int)$room["id"] ?>"
                                            value="<?= (int)$room["id"] ?>"
                                            data-room="<?= htmlspecialchars($room["room_name"]) ?>"
                                            data-price="<?= htmlspecialchars($room["price"]) ?>"
                                            <?= (
                                                isset($_POST["room_id"])
                                                && (int)$_POST["room_id"] === (int)$room["id"]
                                            )
                                            || (
                                                !isset($_POST["room_id"])
                                                && $index === 0
                                            )
                                            ? "checked"
                                            : ""
                                            ?>
                                            required
                                        >


                                        <label
                                            for="room<?= (int)$room["id"] ?>"
                                            class="room-label"
                                        >


                                            <img
                                                src="<?= htmlspecialchars($roomImage) ?>"
                                                class="room-image"
                                                alt="<?= htmlspecialchars($room["room_name"]) ?>"
                                            >


                                            <div class="room-info">

                                                <h4>

                                                    <?= htmlspecialchars(
                                                        $room["room_name"]
                                                    ) ?>

                                                </h4>


                                                <p>

                                                    <?= htmlspecialchars(
                                                        $room["description"]
                                                        ?? "Comfortable accommodation for your stay."
                                                    ) ?>

                                                </p>

                                            </div>


                                            <div class="room-price">

                                                <?= number_format(
                                                    (float)$room["price"]
                                                ) ?>

                                                RWF

                                                <small>
                                                    / night
                                                </small>

                                            </div>


                                        </label>

                                    </div>


                                <?php endforeach; ?>


                            <?php endif; ?>


                        </div>

                    </div>


                    <!-- =================================================
                         04 WELLNESS
                    ================================================= -->

                    <div class="form-section">

                        <h3 class="form-section-title">

                            <span>
                                04
                            </span>

                            Wellness Experience

                        </h3>


                        <div class="wellness-options">


                            <?php if (empty($services)): ?>

                                <div class="no-data">

                                    No wellness services are currently available.

                                </div>

                            <?php else: ?>


                                <?php foreach ($services as $service): ?>


                                    <label class="wellness-option">


                                        <input
                                            type="checkbox"
                                            name="services[]"
                                            class="service"
                                            value="<?= (int)$service["id"] ?>"
                                            data-service="<?= htmlspecialchars($service["service_name"]) ?>"
                                            data-price="<?= htmlspecialchars($service["price"]) ?>"
                                            <?= (
                                                isset($_POST["services"])
                                                && is_array($_POST["services"])
                                                && in_array(
                                                    (int)$service["id"],
                                                    array_map(
                                                        "intval",
                                                        $_POST["services"]
                                                    )
                                                )
                                            )
                                            ? "checked"
                                            : ""
                                            ?>
                                        >


                                        <strong>

                                            <?= htmlspecialchars(
                                                $service["service_name"]
                                            ) ?>

                                            —

                                            <?= number_format(
                                                (float)$service["price"]
                                            ) ?>

                                            RWF

                                        </strong>


                                        <p>

                                            <?= htmlspecialchars(
                                                $service["description"]
                                                ?? "Enjoy our wellness service."
                                            ) ?>

                                        </p>


                                    </label>


                                <?php endforeach; ?>


                            <?php endif; ?>


                        </div>

                    </div>


                    <!-- =================================================
                         05 SPECIAL REQUEST
                    ================================================= -->

                    <div class="form-section">

                        <h3 class="form-section-title">

                            <span>
                                05
                            </span>

                            Special Request

                        </h3>


                        <textarea
                            id="specialRequest"
                            name="special_request"
                            placeholder="Any special requests, arrival time or anything you would like us to know?"
                        ><?= htmlspecialchars($_POST["special_request"] ?? "") ?></textarea>

                    </div>


                </form>

            </div>


            <!-- =================================================
                 BOOKING SUMMARY
            ================================================= -->

            <aside class="summary-card">


                <div class="summary-top">

                    <small>
                        YOUR RESERVATION
                    </small>

                    <h3>
                        Booking Summary
                    </h3>

                </div>


                <div class="summary-details">


                    <!-- GUEST -->

                    <div class="summary-row">

                        <span>
                            Guest
                        </span>

                        <span id="summaryGuest">
                            —
                        </span>

                    </div>


                    <!-- DATES -->

                    <div class="summary-row">

                        <span>
                            Stay
                        </span>

                        <span id="summaryDates">
                            Select dates
                        </span>

                    </div>


                    <!-- NIGHTS -->

                    <div class="summary-row">

                        <span>
                            Nights
                        </span>

                        <span id="summaryNights">
                            0
                        </span>

                    </div>


                    <!-- GUESTS -->

                    <div class="summary-row">

                        <span>
                            Guests
                        </span>

                        <span id="summaryGuests">
                            2 Adults
                        </span>

                    </div>


                    <!-- ROOM -->

                    <div class="summary-row">

                        <span>
                            Room
                        </span>

                        <span id="summaryRoom">
                            —
                        </span>

                    </div>


                    <!-- ROOM PRICE -->

                    <div class="summary-row">

                        <span>
                            Room Price
                        </span>

                        <span id="summaryRoomPrice">
                            0 RWF
                        </span>

                    </div>


                    <!-- SERVICES -->

                    <div class="summary-row">

                        <span>
                            Wellness
                        </span>

                        <span id="summaryServices">
                            None
                        </span>

                    </div>


                </div>


                <!-- =================================================
                     TOTAL
                ================================================= -->

                <div class="price-box">

                    <small>
                        ESTIMATED TOTAL
                    </small>


                    <div class="total-price">

                        <strong id="totalPrice">
                            0 RWF
                        </strong>

                    </div>

                </div>


                <!-- =================================================
                     SUBMIT
                ================================================= -->

                <button
                    type="submit"
                    form="bookingForm"
                    class="book-button"
                    id="bookButton"
                    <?= empty($rooms) ? "disabled" : "" ?>
                >

                    Confirm Booking

                    <i class="fa-solid fa-arrow-right"></i>

                </button>


                <div class="secure-note">

                    <i class="fa-solid fa-shield-halved"></i>

                    Your booking request will be
                    securely saved with Triple Guest House.

                </div>


            </aside>


        </div>

    </div>

</section>


<!-- =====================================================
     TRUST SECTION
===================================================== -->

<section class="trust-section">

    <div class="container trust-grid">


        <!-- TRUST 1 -->

        <div class="trust-item">

            <div class="trust-icon">

                <i class="fa-solid fa-calendar-check"></i>

            </div>

            <div>

                <h4>
                    Easy Reservation
                </h4>

                <p>
                    Simple and fast booking process.
                </p>

            </div>

        </div>


        <!-- TRUST 2 -->

        <div class="trust-item">

            <div class="trust-icon">

                <i class="fa-solid fa-spa"></i>

            </div>

            <div>

                <h4>
                    Wellness Experience
                </h4>

                <p>
                    Sauna and massage available.
                </p>

            </div>

        </div>


        <!-- TRUST 3 -->

        <div class="trust-item">

            <div class="trust-icon">

                <i class="fa-solid fa-headset"></i>

            </div>

            <div>

                <h4>
                    Personal Assistance
                </h4>

                <p>
                    Our team is ready to help you.
                </p>

            </div>

        </div>


    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <div class="container footer-grid">


        <!-- BRAND -->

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


            <!-- SOCIAL MEDIA -->

            <div class="footer-social">


                <a
                    href="#"
                    target="_blank"
                    aria-label="Facebook"
                >

                    <i class="fa-brands fa-facebook-f"></i>

                </a>


                <a
                    href="#"
                    target="_blank"
                    aria-label="Instagram"
                >

                    <i class="fa-brands fa-instagram"></i>

                </a>


                <a
                    href="#"
                    target="_blank"
                    aria-label="TikTok"
                >

                    <i class="fa-brands fa-tiktok"></i>

                </a>


                <a
                    href="#"
                    target="_blank"
                    aria-label="YouTube"
                >

                    <i class="fa-brands fa-youtube"></i>

                </a>


            </div>

        </div>


        <!-- QUICK LINKS -->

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


                <a href="rooms.php">
                    Rooms
                </a>


                <a href="sauna.php">
                    Sauna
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


        <!-- SERVICES -->

        <div>

            <h3 class="footer-title">
                Services
            </h3>


            <div class="footer-links">


                <a href="rooms.php">
                    Accommodation
                </a>


                <a href="sauna.php">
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


        <!-- CONTACT -->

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

                <i class="fa-brands fa-whatsapp"></i>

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
     WHATSAPP FLOATING BUTTON
===================================================== -->

<a
    href="https://wa.me/250784599080"
    class="whatsapp"
    target="_blank"
    aria-label="Chat on WhatsApp"
>

    <i class="fa-brands fa-whatsapp"></i>

</a>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

/*
|--------------------------------------------------------------------------
| ELEMENTS
|--------------------------------------------------------------------------
*/

const guestName =
    document.getElementById("guestName");

const checkIn =
    document.getElementById("checkIn");

const checkOut =
    document.getElementById("checkOut");

const adults =
    document.getElementById("adults");

const children =
    document.getElementById("children");

const roomInputs =
    document.querySelectorAll(
        'input[name="room_id"]'
    );

const serviceInputs =
    document.querySelectorAll(
        ".service"
    );


const summaryGuest =
    document.getElementById(
        "summaryGuest"
    );

const summaryDates =
    document.getElementById(
        "summaryDates"
    );

const summaryNights =
    document.getElementById(
        "summaryNights"
    );

const summaryGuests =
    document.getElementById(
        "summaryGuests"
    );

const summaryRoom =
    document.getElementById(
        "summaryRoom"
    );

const summaryRoomPrice =
    document.getElementById(
        "summaryRoomPrice"
    );

const summaryServices =
    document.getElementById(
        "summaryServices"
    );

const totalPrice =
    document.getElementById(
        "totalPrice"
    );


/*
|--------------------------------------------------------------------------
| FORMAT MONEY
|--------------------------------------------------------------------------
*/

function formatMoney(number) {

    return Number(number)
        .toLocaleString("en-US")
        + " RWF";

}


/*
|--------------------------------------------------------------------------
| CALCULATE NIGHTS
|--------------------------------------------------------------------------
*/

function calculateNights() {

    if (
        !checkIn ||
        !checkOut ||
        !checkIn.value ||
        !checkOut.value
    ) {

        return 0;
    }


    const start =
        new Date(
            checkIn.value +
            "T00:00:00"
        );


    const end =
        new Date(
            checkOut.value +
            "T00:00:00"
        );


    const difference =
        end.getTime() -
        start.getTime();


    const nights =
        difference /
        (1000 * 60 * 60 * 24);


    return nights > 0
        ? nights
        : 0;
}


/*
|--------------------------------------------------------------------------
| UPDATE SUMMARY
|--------------------------------------------------------------------------
*/

function updateSummary() {


    /*
    |--------------------------------------------------------------------------
    | GUEST
    |--------------------------------------------------------------------------
    */

    summaryGuest.textContent =
        guestName.value.trim() ||
        "—";


    /*
    |--------------------------------------------------------------------------
    | NIGHTS
    |--------------------------------------------------------------------------
    */

    const nights =
        calculateNights();


    summaryNights.textContent =
        nights;


    /*
    |--------------------------------------------------------------------------
    | DATES
    |--------------------------------------------------------------------------
    */

    if (
        checkIn.value &&
        checkOut.value
    ) {

        summaryDates.textContent =
            checkIn.value +
            " → " +
            checkOut.value;

    } else {

        summaryDates.textContent =
            "Select dates";
    }


    /*
    |--------------------------------------------------------------------------
    | GUESTS
    |--------------------------------------------------------------------------
    */

    const adultCount =
        Number(adults.value);


    const childCount =
        Number(children.value);


    summaryGuests.textContent =
        adultCount +
        (
            adultCount === 1
            ? " Adult"
            : " Adults"
        ) +
        (
            childCount > 0
            ? " + " +
              childCount +
              (
                  childCount === 1
                  ? " Child"
                  : " Children"
              )
            : ""
        );


    /*
    |--------------------------------------------------------------------------
    | ROOM
    |--------------------------------------------------------------------------
    */

    const selectedRoom =
        document.querySelector(
            'input[name="room_id"]:checked'
        );


    let roomName = "—";

    let roomPrice = 0;


    if (selectedRoom) {

        roomName =
            selectedRoom.dataset.room;

        roomPrice =
            Number(
                selectedRoom.dataset.price
            );
    }


    summaryRoom.textContent =
        roomName;


    summaryRoomPrice.textContent =
        formatMoney(roomPrice);


    /*
    |--------------------------------------------------------------------------
    | SERVICES
    |--------------------------------------------------------------------------
    */

    let serviceNames = [];

    let serviceTotal = 0;


    serviceInputs.forEach(
        function(service) {

            if (service.checked) {

                serviceNames.push(
                    service.dataset.service
                );


                serviceTotal +=
                    Number(
                        service.dataset.price
                    );
            }

        }
    );


    summaryServices.textContent =
        serviceNames.length > 0
        ? serviceNames.join(", ")
        : "None";


    /*
    |--------------------------------------------------------------------------
    | TOTAL
    |--------------------------------------------------------------------------
    */

    const roomTotal =
        roomPrice * nights;


    const total =
        roomTotal +
        serviceTotal;


    totalPrice.textContent =
        formatMoney(total);
}


/*
|--------------------------------------------------------------------------
| TODAY
|--------------------------------------------------------------------------
*/

const today =
    new Date()
        .toISOString()
        .split("T")[0];


if (checkIn) {

    checkIn.min =
        today;
}


if (checkOut) {

    checkOut.min =
        today;
}


/*
|--------------------------------------------------------------------------
| CHECK-IN
|--------------------------------------------------------------------------
*/

if (checkIn) {

    checkIn.addEventListener(
        "change",
        function() {


            if (checkIn.value) {

                checkOut.min =
                    checkIn.value;
            }


            if (
                checkOut.value &&
                checkOut.value <=
                checkIn.value
            ) {

                checkOut.value = "";
            }


            updateSummary();

        }
    );
}


/*
|--------------------------------------------------------------------------
| CHECK-OUT
|--------------------------------------------------------------------------
*/

if (checkOut) {

    checkOut.addEventListener(
        "change",
        updateSummary
    );
}


/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/

if (guestName) {

    guestName.addEventListener(
        "input",
        updateSummary
    );
}


/*
|--------------------------------------------------------------------------
| ADULTS
|--------------------------------------------------------------------------
*/

if (adults) {

    adults.addEventListener(
        "change",
        updateSummary
    );
}


/*
|--------------------------------------------------------------------------
| CHILDREN
|--------------------------------------------------------------------------
*/

if (children) {

    children.addEventListener(
        "change",
        updateSummary
    );
}


/*
|--------------------------------------------------------------------------
| ROOMS
|--------------------------------------------------------------------------
*/

roomInputs.forEach(
    function(room) {

        room.addEventListener(
            "change",
            updateSummary
        );

    }
);


/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/

serviceInputs.forEach(
    function(service) {

        service.addEventListener(
            "change",
            updateSummary
        );

    }
);


/*
|--------------------------------------------------------------------------
| INITIAL SUMMARY
|--------------------------------------------------------------------------
*/

updateSummary();


/*
|--------------------------------------------------------------------------
| FORM VALIDATION
|--------------------------------------------------------------------------
*/

const bookingForm =
    document.getElementById(
        "bookingForm"
    );


if (bookingForm) {

    bookingForm.addEventListener(
        "submit",
        function(event) {


            const nights =
                calculateNights();


            if (nights <= 0) {

                event.preventDefault();

                alert(
                    "Please select a valid check-in and check-out date."
                );

                return;
            }


            const selectedRoom =
                document.querySelector(
                    'input[name="room_id"]:checked'
                );


            if (!selectedRoom) {

                event.preventDefault();

                alert(
                    "Please select a room."
                );

                return;
            }

        }
    );
}

</script>


</body>

</html>
