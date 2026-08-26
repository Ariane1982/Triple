
<?php

session_start();

/*
|--------------------------------------------------------------------------
| DATABASE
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

$messageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($messageId <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET MESSAGE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT *
    FROM contact_messages
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $messageId);
$stmt->execute();

$result = $stmt->get_result();
$message = $result->fetch_assoc();

$stmt->close();


if (!$message) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| MESSAGE DATA
|--------------------------------------------------------------------------
*/

$name = $message['name'] ?? '';
$phone = $message['phone'] ?? '';
$email = $message['email'] ?? '';
$subject = $message['subject'] ?? '';
$originalMessage = $message['message'] ?? '';
$status = $message['status'] ?? 'unread';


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
| DEFAULT REPLY
|--------------------------------------------------------------------------
*/

$defaultReply =
"Hello " . $name . ",\n\n" .
"Thank you for contacting Triple Guest House.\n\n" .
"Regarding your enquiry about " . ($subject ?: "your request") . ", " .
"we are happy to assist you.\n\n" .
"Please let us know if you need any further information.\n\n" .
"Kind regards,\n" .
"Triple Guest House";


/*
|--------------------------------------------------------------------------
| ESCAPE HELPER
|--------------------------------------------------------------------------
*/

function e($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Reply Message | Triple Guest House
    </title>

    <!-- GOOGLE FONTS -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">


    <!-- FONT AWESOME -->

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
            font-size: 25px;
        }


        .page-header p {
            color: #819087;
            font-size: 9px;
            margin-top: 4px;
        }


        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: #123c2a;
            border: 1px solid #e1ebe5;
            padding: 11px 16px;
            font-size: 9px;
            font-weight: 600;
        }


        .back-btn:hover {
            border-color: #2f8055;
            color: #2f8055;
        }


        /* =====================================================
           REPLY GRID
        ===================================================== */

        .reply-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 25px;
        }


        .panel {
            background: #fff;
            border: 1px solid #e5ede8;
        }


        .panel-header {
            padding: 20px 22px;
            border-bottom: 1px solid #e7eee9;
        }


        .panel-header h3 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 19px;
        }


        .panel-header p {
            color: #89958e;
            font-size: 8px;
            margin-top: 4px;
        }


        /* =====================================================
           GUEST INFORMATION
        ===================================================== */

        .guest-details {
            padding: 22px;
        }


        .guest-avatar {
            width: 58px;
            height: 58px;
            background: #eaf5ee;
            color: #2f8055;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            border-radius: 50%;
            margin-bottom: 15px;
        }


        .guest-details h3 {
            color: #123c2a;
            font-size: 16px;
            margin-bottom: 4px;
        }


        .guest-details .subject {
            color: #2f8055;
            font-size: 9px;
            font-weight: 600;
            margin-bottom: 20px;
        }


        .detail-row {
            display: flex;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #edf1ee;
        }


        .detail-row:last-child {
            border-bottom: 0;
        }


        .detail-icon {
            width: 32px;
            height: 32px;
            background: #f0f7f3;
            color: #2f8055;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }


        .detail-text small {
            display: block;
            color: #89958e;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: .8px;
        }


        .detail-text strong,
        .detail-text a {
            display: block;
            color: #123c2a;
            font-size: 9px;
            margin-top: 3px;
            word-break: break-word;
        }


        .detail-text a:hover {
            color: #2f8055;
        }


        /* =====================================================
           ORIGINAL MESSAGE
        ===================================================== */

        .original-message {
            margin-top: 22px;
            background: #f7faf8;
            border-left: 3px solid #2f8055;
            padding: 17px;
        }


        .original-message small {
            color: #738179;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }


        .original-message p {
            color: #506057;
            font-size: 9px;
            line-height: 1.8;
            margin-top: 9px;
            white-space: pre-wrap;
        }


        /* =====================================================
           REPLY FORM
        ===================================================== */

        .reply-form {
            padding: 22px;
        }


        .form-group {
            margin-bottom: 18px;
        }


        .form-group label {
            display: block;
            color: #506057;
            font-size: 8px;
            font-weight: 600;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: .7px;
        }


        .form-group input,
        .form-group textarea {
            width: 100%;
            border: 1px solid #dfe9e3;
            background: #fbfdfc;
            padding: 12px 13px;
            font-family: "Poppins", sans-serif;
            font-size: 9px;
            color: #26372e;
            outline: none;
            transition: .3s;
        }


        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2f8055;
            background: #fff;
        }


        .form-group textarea {
            min-height: 260px;
            resize: vertical;
            line-height: 1.8;
        }


        .reply-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 5px;
        }


        .reply-btn {
            border: 0;
            padding: 14px;
            font-family: "Poppins", sans-serif;
            font-size: 9px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: .3s;
        }


        .whatsapp-btn {
            background: #2f8055;
            color: #fff;
        }


        .whatsapp-btn:hover {
            background: #123c2a;
        }


        .email-btn {
            background: #123c2a;
            color: #fff;
        }


        .email-btn:hover {
            background: #2f8055;
        }


        /* =====================================================
           NOTICE
        ===================================================== */

        .reply-notice {
            margin-top: 18px;
            background: #f0f7f3;
            border: 1px solid #dcebe1;
            padding: 13px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }


        .reply-notice i {
            color: #2f8055;
            margin-top: 2px;
        }


        .reply-notice p {
            color: #637269;
            font-size: 8px;
            line-height: 1.6;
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

            .reply-grid {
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

            .reply-actions {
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
    ===================================================== -->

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
    ===================================================== -->

    <main class="main">


        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-left">

                <h1>
                    Reply Message
                </h1>

                <p>
                    Respond to your guest enquiry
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


            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Respond to <?= e($name) ?>
                    </h2>

                    <p>
                        Review the enquiry and send your response.
                    </p>

                </div>


                <a href="view.php?id=<?= $messageId ?>"
                   class="back-btn">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back to Message

                </a>

            </div>



            <!-- =================================================
                 REPLY GRID
            ================================================== -->

            <div class="reply-grid">


                <!-- =================================================
                     GUEST INFORMATION
                ================================================== -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Guest Information
                        </h3>

                        <p>
                            Contact details and original enquiry
                        </p>

                    </div>


                    <div class="guest-details">


                        <div class="guest-avatar">

                            <i class="fa-solid fa-user"></i>

                        </div>


                        <h3>
                            <?= e($name) ?>
                        </h3>


                        <div class="subject">

                            <?= e($subject ?: "General Enquiry") ?>

                        </div>


                        <!-- PHONE -->

                        <div class="detail-row">

                            <div class="detail-icon">

                                <i class="fa-solid fa-phone"></i>

                            </div>

                            <div class="detail-text">

                                <small>
                                    Phone
                                </small>

                                <?php if ($phone): ?>

                                    <a href="tel:<?= e($phone) ?>">
                                        <?= e($phone) ?>
                                    </a>

                                <?php else: ?>

                                    <strong>
                                        Not provided
                                    </strong>

                                <?php endif; ?>

                            </div>

                        </div>


                        <!-- WHATSAPP -->

                        <div class="detail-row">

                            <div class="detail-icon">

                                <i class="fa-brands fa-whatsapp"></i>

                            </div>

                            <div class="detail-text">

                                <small>
                                    WhatsApp
                                </small>

                                <?php if ($phone): ?>

                                    <a
                                        href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $phone) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer">

                                        Open WhatsApp

                                    </a>

                                <?php else: ?>

                                    <strong>
                                        Not available
                                    </strong>

                                <?php endif; ?>

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="detail-row">

                            <div class="detail-icon">

                                <i class="fa-solid fa-envelope"></i>

                            </div>

                            <div class="detail-text">

                                <small>
                                    Email
                                </small>

                                <?php if ($email): ?>

                                    <a href="mailto:<?= e($email) ?>">
                                        <?= e($email) ?>
                                    </a>

                                <?php else: ?>

                                    <strong>
                                        Not provided
                                    </strong>

                                <?php endif; ?>

                            </div>

                        </div>


                        <!-- ORIGINAL MESSAGE -->

                        <div class="original-message">

                            <small>
                                Original Message
                            </small>

                            <p>
                                <?= e($originalMessage) ?>
                            </p>

                        </div>

                    </div>

                </div>



                <!-- =================================================
                     REPLY
                ================================================== -->

                <div class="panel">

                    <div class="panel-header">

                        <h3>
                            Compose Reply
                        </h3>

                        <p>
                            Choose how you want to contact the guest.
                        </p>

                    </div>


                    <div class="reply-form">

                        <div class="form-group">

                            <label>
                                Recipient
                            </label>

                            <input
                                type="text"
                                value="<?= e($name) ?>"
                                readonly>

                        </div>


                        <div class="form-group">

                            <label>
                                Subject
                            </label>

                            <input
                                type="text"
                                id="replySubject"
                                value="Re: <?= e($subject ?: 'Your enquiry') ?>">

                        </div>


                        <div class="form-group">

                            <label>
                                Your Message
                            </label>

                            <textarea
                                id="replyMessage"><?= e($defaultReply) ?></textarea>

                        </div>


                        <div class="reply-actions">


                            <!-- WHATSAPP -->

                            <?php if ($phone): ?>

                                <button
                                    type="button"
                                    class="reply-btn whatsapp-btn"
                                    onclick="sendWhatsApp()">

                                    <i class="fa-brands fa-whatsapp"></i>

                                    Reply via WhatsApp

                                </button>

                            <?php else: ?>

                                <button
                                    type="button"
                                    class="reply-btn whatsapp-btn"
                                    disabled
                                    style="opacity:.45;cursor:not-allowed;">

                                    <i class="fa-brands fa-whatsapp"></i>

                                    No Phone Number

                                </button>

                            <?php endif; ?>


                            <!-- EMAIL -->

                            <?php if ($email): ?>

                                <button
                                    type="button"
                                    class="reply-btn email-btn"
                                    onclick="sendEmail()">

                                    <i class="fa-solid fa-paper-plane"></i>

                                    Reply via Email

                                </button>

                            <?php else: ?>

                                <button
                                    type="button"
                                    class="reply-btn email-btn"
                                    disabled
                                    style="opacity:.45;cursor:not-allowed;">

                                    <i class="fa-solid fa-envelope"></i>

                                    No Email Address

                                </button>

                            <?php endif; ?>


                        </div>


                        <div class="reply-notice">

                            <i class="fa-solid fa-circle-info"></i>

                            <p>
                                WhatsApp opens a conversation with the guest
                                using the phone number submitted with this
                                enquiry. Email opens the visitor's default
                                mail application.
                            </p>

                        </div>

                    </div>

                </div>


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



<script>

function sendWhatsApp()
{
    const phone =
        <?= json_encode(
            preg_replace('/[^0-9]/', '', $phone)
        ) ?>;

    const name =
        <?= json_encode($name) ?>;

    const subject =
        document.getElementById("replySubject").value;

    const message =
        document.getElementById("replyMessage").value;


    if (!phone) {

        alert("This guest did not provide a phone number.");

        return;

    }


    const whatsappMessage =
        "Hello " +
        name +
        ",\n\n" +
        message +
        "\n\n" +
        "Kind regards,\n" +
        "Triple Guest House";


    const url =
        "https://wa.me/" +
        phone +
        "?text=" +
        encodeURIComponent(whatsappMessage);


    window.open(
        url,
        "_blank"
    );
}



function sendEmail()
{
    const email =
        <?= json_encode($email) ?>;

    const subject =
        document.getElementById("replySubject").value;

    const message =
        document.getElementById("replyMessage").value;


    if (!email) {

        alert("This guest did not provide an email address.");

        return;

    }


    const mailto =
        "mailto:" +
        email +
        "?subject=" +
        encodeURIComponent(subject) +
        "&body=" +
        encodeURIComponent(message);


    window.location.href = mailto;
}

</script>


</body>

</html>
