```php
<?php

session_start();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
| view.php is inside:
| admin/contact/view.php
|
| Therefore the correct path is:
| ../../includes/db.php
|--------------------------------------------------------------------------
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
| GET MESSAGE ID
|--------------------------------------------------------------------------
*/

$messageId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($messageId <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| FETCH MESSAGE
|--------------------------------------------------------------------------
*/

$message = null;

$stmt = $conn->prepare("
    SELECT *
    FROM contact_messages
    WHERE id = ?
    LIMIT 1
");

if ($stmt) {

    $stmt->bind_param("i", $messageId);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result) {
        $message = $result->fetch_assoc();
    }

    $stmt->close();
}


if (!$message) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| MARK MESSAGE AS READ
|--------------------------------------------------------------------------
*/

if (
    isset($message['status']) &&
    strtolower(trim($message['status'])) === 'unread'
) {

    $update = $conn->prepare("
        UPDATE contact_messages
        SET status = 'read'
        WHERE id = ?
    ");

    if ($update) {
        $update->bind_param("i", $messageId);
        $update->execute();
        $update->close();

        $message['status'] = 'read';
    }
}


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/

function messageValue($message, $keys, $default = "—")
{
    foreach ($keys as $key) {

        if (
            isset($message[$key]) &&
            trim((string)$message[$key]) !== ""
        ) {
            return $message[$key];
        }
    }

    return $default;
}


function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}


/*
|--------------------------------------------------------------------------
| MESSAGE DATA
|--------------------------------------------------------------------------
*/

$name = messageValue(
    $message,
    ['name', 'full_name', 'sender_name'],
    'Guest'
);

$phone = messageValue(
    $message,
    ['phone', 'phone_number'],
    ''
);

$email = messageValue(
    $message,
    ['email', 'email_address'],
    ''
);

$subject = messageValue(
    $message,
    ['subject'],
    'General Enquiry'
);

$messageText = messageValue(
    $message,
    ['message', 'content', 'body'],
    'No message content.'
);

$status = messageValue(
    $message,
    ['status'],
    'unread'
);

$createdAt = messageValue(
    $message,
    ['created_at', 'created'],
    ''
);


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
| STATUS CLASS
|--------------------------------------------------------------------------
*/

$statusClass = strtolower(trim($status));

if (!in_array($statusClass, ['read', 'unread', 'replied'])) {
    $statusClass = 'read';
}


/*
|--------------------------------------------------------------------------
| WHATSAPP LINK
|--------------------------------------------------------------------------
*/

$cleanPhone = preg_replace(
    '/[^0-9]/',
    '',
    $phone
);

if (substr($cleanPhone, 0, 1) === '0') {
    $cleanPhone = '250' . substr($cleanPhone, 1);
}

$whatsappMessage =
    "Hello " . $name . ",\n\n" .
    "Thank you for contacting Triple Guest House regarding: " .
    $subject . ".\n\n";


$whatsappUrl =
    "https://wa.me/" .
    $cleanPhone .
    "?text=" .
    urlencode($whatsappMessage);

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
        View Message | Triple Guest House
    </title>


    <!-- GOOGLE FONTS -->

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


    <!-- FONT AWESOME -->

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
           BREADCRUMB
        ===================================================== */

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 9px;
            color: #8a9790;
        }


        .breadcrumb a {
            color: #2f8055;
            font-weight: 600;
        }


        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }


        .page-header h2 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 26px;
        }


        .page-header p {
            color: #87938c;
            font-size: 9px;
            margin-top: 5px;
        }


        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1px solid #e2ebe5;
            color: #123c2a;
            padding: 11px 16px;
            font-size: 9px;
            font-weight: 600;
        }


        .back-btn:hover {
            border-color: #2f8055;
            color: #2f8055;
        }


        /* =====================================================
           MESSAGE GRID
        ===================================================== */

        .message-grid {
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


        /* =====================================================
           MESSAGE CONTENT
        ===================================================== */

        .message-content {
            padding: 28px;
        }


        .subject {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 25px;
            line-height: 1.35;
            margin-bottom: 12px;
        }


        .message-date {
            color: #89958e;
            font-size: 8px;
            margin-bottom: 25px;
        }


        .message-body {
            border-top: 1px solid #edf1ee;
            padding-top: 25px;
            color: #526158;
            font-size: 11px;
            line-height: 2;
            white-space: pre-wrap;
            word-break: break-word;
        }


        /* =====================================================
           GUEST INFORMATION
        ===================================================== */

        .guest-info {
            padding: 22px;
        }


        .guest-profile {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf1ee;
            margin-bottom: 10px;
        }


        .guest-avatar {
            width: 48px;
            height: 48px;
            background: #eaf5ee;
            color: #2f8055;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            border-radius: 50%;
        }


        .guest-profile h4 {
            color: #123c2a;
            font-size: 12px;
        }


        .guest-profile span {
            display: block;
            color: #89958e;
            font-size: 8px;
            margin-top: 3px;
        }


        .detail-item {
            padding: 15px 0;
            border-bottom: 1px solid #edf1ee;
        }


        .detail-item:last-child {
            border-bottom: 0;
        }


        .detail-item small {
            display: block;
            color: #8a9790;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }


        .detail-item strong,
        .detail-item a {
            color: #123c2a;
            font-size: 10px;
            word-break: break-word;
        }


        .detail-item a:hover {
            color: #2f8055;
        }


        /* =====================================================
           STATUS
        ===================================================== */

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 7px;
            font-weight: 600;
            text-transform: uppercase;
        }


        .status.read {
            background: #e7f0f7;
            color: #39739c;
        }


        .status.unread {
            background: #fff6df;
            color: #a77b17;
        }


        .status.replied {
            background: #e8f6ed;
            color: #2f8055;
        }


        /* =====================================================
           ACTIONS
        ===================================================== */

        .actions {
            padding: 22px;
            border-top: 1px solid #e7eee9;
            display: grid;
            gap: 10px;
        }


        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 15px;
            font-size: 9px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: .3s;
        }


        .action-btn.primary {
            background: #2f8055;
            color: #fff;
        }


        .action-btn.primary:hover {
            background: #246b45;
        }


        .action-btn.whatsapp {
            background: #eaf5ee;
            color: #2f8055;
        }


        .action-btn.whatsapp:hover {
            background: #d8ecdf;
        }


        .action-btn.email {
            background: #f4f7f5;
            color: #123c2a;
            border-color: #e2ebe5;
        }


        .action-btn.email:hover {
            border-color: #2f8055;
        }


        .action-btn.delete {
            background: #fff;
            color: #b65353;
            border-color: #f0dede;
        }


        .action-btn.delete:hover {
            background: #fbe9e9;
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

        @media(max-width: 1000px) {

            .message-grid {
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

            .page-header {
                display: block;
            }

            .back-btn {
                margin-top: 15px;
            }

        }


        @media(max-width: 450px) {

            .admin-profile > div {
                display: none;
            }

            .message-content {
                padding: 20px;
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
                alt="Triple Guest House"
            >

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


        <a
            href="index.php"
            class="active"
        >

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


        <a
            href="../../index.php"
            target="_blank"
        >

            <i class="fa-solid fa-globe"></i>

            View Website

        </a>


        <a
            href="../logout.php"
            class="logout-link"
        >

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
                    View Message
                </h1>

                <p>
                    Manage guest communication
                </p>

            </div>


            <div class="admin-profile">

                <div class="admin-avatar">

                    <i class="fa-solid fa-user"></i>

                </div>

                <div>

                    <strong>
                        <?php echo e($adminName); ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </header>



        <!-- CONTENT -->

        <section class="content">


            <!-- BREADCRUMB -->

            <div class="breadcrumb">

                <a href="../dashboard.php">
                    Dashboard
                </a>

                <span>/</span>

                <a href="index.php">
                    Messages
                </a>

                <span>/</span>

                View Message

            </div>



            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Message Details
                    </h2>

                    <p>
                        Review and respond to this guest enquiry.
                    </p>

                </div>


                <a
                    href="index.php"
                    class="back-btn"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Messages

                </a>

            </div>



            <!-- MESSAGE GRID -->

            <div class="message-grid">


                <!-- MESSAGE -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Guest Message
                        </h3>

                        <span class="status <?php echo e($statusClass); ?>">

                            <?php echo e($status); ?>

                        </span>

                    </div>


                    <div class="message-content">

                        <div class="subject">

                            <?php echo e($subject); ?>

                        </div>


                        <?php if ($createdAt !== ''): ?>

                            <div class="message-date">

                                <i class="fa-regular fa-clock"></i>

                                Received:
                                <?php echo e($createdAt); ?>

                            </div>

                        <?php endif; ?>


                        <div class="message-body">

                            <?php echo e($messageText); ?>

                        </div>

                    </div>

                </div>



                <!-- GUEST INFORMATION -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Guest Information
                        </h3>

                    </div>


                    <div class="guest-info">


                        <div class="guest-profile">

                            <div class="guest-avatar">

                                <i class="fa-solid fa-user"></i>

                            </div>


                            <div>

                                <h4>
                                    <?php echo e($name); ?>
                                </h4>

                                <span>
                                    Guest / Enquirer
                                </span>

                            </div>

                        </div>



                        <!-- PHONE -->

                        <div class="detail-item">

                            <small>
                                Phone Number
                            </small>


                            <?php if ($phone !== ''): ?>

                                <a href="tel:<?php echo e($phone); ?>">

                                    <i class="fa-solid fa-phone"></i>

                                    <?php echo e($phone); ?>

                                </a>

                            <?php else: ?>

                                <strong>
                                    —
                                </strong>

                            <?php endif; ?>

                        </div>



                        <!-- EMAIL -->

                        <div class="detail-item">

                            <small>
                                Email Address
                            </small>


                            <?php if ($email !== ''): ?>

                                <a href="mailto:<?php echo e($email); ?>">

                                    <i class="fa-solid fa-envelope"></i>

                                    <?php echo e($email); ?>

                                </a>

                            <?php else: ?>

                                <strong>
                                    —
                                </strong>

                            <?php endif; ?>

                        </div>



                        <!-- SUBJECT -->

                        <div class="detail-item">

                            <small>
                                Subject
                            </small>

                            <strong>
                                <?php echo e($subject); ?>
                            </strong>

                        </div>



                        <!-- STATUS -->

                        <div class="detail-item">

                            <small>
                                Message Status
                            </small>

                            <span class="status <?php echo e($statusClass); ?>">

                                <?php echo e($status); ?>

                            </span>

                        </div>

                    </div>



                    <!-- ACTIONS -->

                    <div class="actions">


                        <!-- REPLY -->

                        <?php if ($email !== ''): ?>

                            <a
                                href="mailto:<?php echo e($email); ?>?subject=<?php echo urlencode('Re: ' . $subject); ?>"
                                class="action-btn primary"
                            >

                                <i class="fa-solid fa-reply"></i>

                                Reply by Email

                            </a>

                        <?php endif; ?>



                        <!-- WHATSAPP -->

                        <?php if ($cleanPhone !== ''): ?>

                            <a
                                href="<?php echo e($whatsappUrl); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="action-btn whatsapp"
                            >

                                <i class="fa-brands fa-whatsapp"></i>

                                Reply on WhatsApp

                            </a>

                        <?php endif; ?>



                        <!-- EMAIL -->

                        <?php if ($email !== ''): ?>

                            <a
                                href="mailto:<?php echo e($email); ?>"
                                class="action-btn email"
                            >

                                <i class="fa-solid fa-envelope"></i>

                                Send Email

                            </a>

                        <?php endif; ?>



                        <!-- DELETE -->

                        <a
                            href="delete.php?id=<?php echo $messageId; ?>"
                            class="action-btn delete"
                            onclick="return confirm('Are you sure you want to delete this message?');"
                        >

                            <i class="fa-solid fa-trash"></i>

                            Delete Message

                        </a>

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
```
