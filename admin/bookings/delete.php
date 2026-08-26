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


/* =====================================================
   CHECK IF BOOKING EXISTS
===================================================== */

$check = $conn->prepare("
    SELECT id
    FROM bookings
    WHERE id = ?
    LIMIT 1
");

if (!$check) {
    die("Database error: " . $conn->error);
}

$check->bind_param("i", $bookingId);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {

    $check->close();

    header("Location: index.php");
    exit;
}

$check->close();


/* =====================================================
   DELETE BOOKING SERVICES FIRST
===================================================== */

$deleteServices = $conn->prepare("
    DELETE FROM booking_services
    WHERE booking_id = ?
");

if ($deleteServices) {

    $deleteServices->bind_param(
        "i",
        $bookingId
    );

    $deleteServices->execute();

    $deleteServices->close();
}


/* =====================================================
   DELETE BOOKING
===================================================== */

$delete = $conn->prepare("
    DELETE FROM bookings
    WHERE id = ?
");

if (!$delete) {
    die("Database error: " . $conn->error);
}

$delete->bind_param(
    "i",
    $bookingId
);


if ($delete->execute()) {

    $delete->close();

    header("Location: index.php?deleted=1");
    exit;

}


$error = $delete->error;

$delete->close();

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
    Delete Booking | Triple Guest House
</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #f4f7f5;

    font-family: Poppins, Arial, sans-serif;
}

.error-box {
    width: 90%;
    max-width: 500px;

    background: #fff;

    padding: 40px;

    text-align: center;

    border-radius: 8px;

    box-shadow:
        0 10px 35px rgba(0,0,0,.08);
}

.icon {
    width: 65px;
    height: 65px;

    margin: 0 auto 20px;

    border-radius: 50%;

    background: #fae7e7;

    color: #a33b3b;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 28px;
}

h2 {
    color: #123c2a;

    margin-bottom: 10px;
}

p {
    color: #6f7d75;

    font-size: 13px;

    margin-bottom: 25px;
}

a {
    display: inline-block;

    padding: 12px 20px;

    background: #2f8055;

    color: #fff;

    text-decoration: none;

    border-radius: 4px;

    font-size: 12px;
}

a:hover {
    background: #246c46;
}

</style>

</head>

<body>

<div class="error-box">

    <div class="icon">
        !
    </div>

    <h2>
        Unable to Delete Booking
    </h2>

    <p>
        <?= htmlspecialchars($error) ?>
    </p>

    <a href="index.php">
        Back to Bookings
    </a>

</div>

</body>

</html>
```
