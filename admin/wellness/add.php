
<?php
session_start();

require_once "../../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$error = "";
$success = "";

/* =========================================================
   HANDLE FORM SUBMISSION
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $status = $_POST["status"] ?? "available";

    /* -----------------------------------------
       VALIDATION
    ----------------------------------------- */

    if ($title === "") {

        $error = "Please enter the wellness name.";

    } elseif ($price === "" || !is_numeric($price)) {

        $error = "Please enter a valid price.";

    } elseif ((float)$price < 0) {

        $error = "Price cannot be negative.";

    } elseif (!in_array($status, ["available", "unavailable"], true)) {

        $error = "Invalid availability status.";

    } else {

        /* -----------------------------------------
           IMAGE
        ----------------------------------------- */

        $imageName = null;

        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {

                $error = "There was a problem uploading the image.";

            } else {

                $allowedTypes = [
                    "image/jpeg",
                    "image/png",
                    "image/webp",
                    "image/jpg"
                ];

                $fileType =
                    mime_content_type(
                        $_FILES["image"]["tmp_name"]
                    );

                if (!in_array($fileType, $allowedTypes, true)) {

                    $error =
                        "Only JPG, JPEG, PNG and WEBP images are allowed.";

                } elseif (
                    $_FILES["image"]["size"] >
                    5 * 1024 * 1024
                ) {

                    $error =
                        "Image size must not exceed 5MB.";

                } else {

                    $uploadDirectory =
                        "../../images/wellness/";

                    if (!is_dir($uploadDirectory)) {

                        mkdir(
                            $uploadDirectory,
                            0755,
                            true
                        );
                    }

                    $extension =
                        strtolower(
                            pathinfo(
                                $_FILES["image"]["name"],
                                PATHINFO_EXTENSION
                            )
                        );

                    $imageName =
                        "wellness_" .
                        time() .
                        "_" .
                        bin2hex(
                            random_bytes(4)
                        ) .
                        "." .
                        $extension;

                    $destination =
                        $uploadDirectory .
                        $imageName;

                    if (
                        !move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $destination
                        )
                    ) {

                        $error =
                            "Unable to save the uploaded image.";

                        $imageName = null;
                    }
                }
            }
        }


        /* -----------------------------------------
           INSERT
        ----------------------------------------- */

        if ($error === "") {

            $price = (float)$price;

            $stmt = $conn->prepare(
                "INSERT INTO wellness
                (title, description, price, image, status)
                VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {

                $error =
                    "Database error: " .
                    $conn->error;

            } else {

                $stmt->bind_param(
                    "ssdss",
                    $title,
                    $description,
                    $price,
                    $imageName,
                    $status
                );

                if ($stmt->execute()) {

                    header(
                        "Location: index.php?success=added"
                    );

                    exit;

                } else {

                    $error =
                        "Database error: " .
                        $stmt->error;

                    /* Remove uploaded image if DB insert failed */

                    if (
                        $imageName &&
                        file_exists(
                            "../../images/wellness/" .
                            $imageName
                        )
                    ) {

                        unlink(
                            "../../images/wellness/" .
                            $imageName
                        );
                    }
                }

                $stmt->close();
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Add Wellness | Triple Guest House Admin</title>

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
}

.brand-text h2 {

    font-family: "Playfair Display", serif;

    font-size: 18px;

    font-weight: 600;
}

.brand-text span {

    display: block;

    margin-top: 4px;

    color: #a7b9af;

    font-size: 8px;

    letter-spacing: 1.5px;

    text-transform: uppercase;
}

.sidebar-menu {

    padding: 22px 14px;

    flex: 1;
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

    transition: .2s;
}

.menu-link i {

    width: 18px;

    text-align: center;
}

.menu-link:hover {

    color: white;

    background: rgba(255,255,255,.06);
}

.menu-link.active {

    color: white;

    background: rgba(189,227,204,.13);

    border-left:
        3px solid var(--primary-light);

    padding-left: 9px;
}

.menu-link.active i {

    color: var(--primary-light);
}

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
}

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

    max-width: 1100px;

    margin: auto;
}

.page-header {

    margin-bottom: 25px;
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

    font-size: 31px;

    font-weight: 600;
}

.page-header p {

    color: var(--muted);

    font-size: 10px;

    margin-top: 6px;
}


/* =========================================================
   FORM CARD
========================================================= */

.form-card {

    background: var(--white);

    border: 1px solid var(--border);

    border-radius: 12px;

    overflow: hidden;
}

.form-header {

    padding: 22px 25px;

    border-bottom: 1px solid var(--border);

    display: flex;

    align-items: center;

    gap: 13px;
}

.form-header-icon {

    width: 43px;
    height: 43px;

    border-radius: 9px;

    background: #edf6f0;

    color: var(--primary);

    display: flex;

    align-items: center;

    justify-content: center;
}

.form-header h2 {

    font-family: "Playfair Display", serif;

    color: var(--primary-dark);

    font-size: 20px;
}

.form-header p {

    color: var(--muted);

    font-size: 9px;

    margin-top: 3px;
}


/* =========================================================
   ALERT
========================================================= */

.alert {

    margin: 20px 25px 0;

    padding: 12px 14px;

    border-radius: 7px;

    font-size: 10px;

    display: flex;

    align-items: center;

    gap: 9px;
}

.alert.error {

    background: var(--danger-bg);

    color: var(--danger);

    border: 1px solid #f2d2d2;
}


/* =========================================================
   FORM
========================================================= */

form {

    padding: 25px;
}

.form-grid {

    display: grid;

    grid-template-columns:
        repeat(2, 1fr);

    gap: 20px;
}

.form-group {

    display: flex;

    flex-direction: column;
}

.form-group.full {

    grid-column: 1 / -1;
}

label {

    color: var(--primary-dark);

    font-size: 10px;

    font-weight: 600;

    margin-bottom: 7px;
}

.required {

    color: var(--danger);
}

input,
textarea,
select {

    width: 100%;

    border: 1px solid var(--border);

    border-radius: 7px;

    background: #fbfdfb;

    color: var(--text);

    font-family: "Poppins", sans-serif;

    font-size: 10px;

    outline: none;

    transition: .2s;
}

input,
select {

    height: 43px;

    padding: 0 13px;
}

textarea {

    min-height: 125px;

    padding: 12px 13px;

    resize: vertical;
}

input:focus,
textarea:focus,
select:focus {

    border-color: var(--primary);

    background: white;

    box-shadow:
        0 0 0 3px rgba(47,128,85,.08);
}

.help-text {

    color: var(--muted);

    font-size: 8px;

    margin-top: 6px;
}


/* =========================================================
   IMAGE UPLOAD
========================================================= */

.image-upload {

    border: 1px dashed #cbdcd1;

    border-radius: 9px;

    background: #fbfdfb;

    padding: 20px;

    text-align: center;

    cursor: pointer;

    transition: .2s;
}

.image-upload:hover {

    border-color: var(--primary);

    background: #f5faf7;
}

.image-upload i {

    color: var(--primary);

    font-size: 22px;

    margin-bottom: 7px;
}

.image-upload strong {

    display: block;

    color: var(--primary-dark);

    font-size: 10px;
}

.image-upload span {

    display: block;

    color: var(--muted);

    font-size: 8px;

    margin-top: 4px;
}

.image-upload input {

    display: none;
}

.preview {

    display: none;

    width: 100%;

    max-height: 220px;

    object-fit: cover;

    border-radius: 8px;

    margin-top: 12px;
}


/* =========================================================
   STATUS
========================================================= */

.status-options {

    display: flex;

    gap: 10px;
}

.status-option {

    flex: 1;

    position: relative;
}

.status-option input {

    position: absolute;

    opacity: 0;

    pointer-events: none;
}

.status-label {

    height: 43px;

    border: 1px solid var(--border);

    border-radius: 7px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    cursor: pointer;

    color: var(--muted);

    font-size: 9px;

    transition: .2s;
}

.status-label i {

    font-size: 9px;
}

.status-option input:checked + .status-label.available {

    color: var(--success);

    background: var(--success-bg);

    border-color: #b9ddc6;
}

.status-option input:checked + .status-label.unavailable {

    color: var(--danger);

    background: var(--danger-bg);

    border-color: #edc5c5;
}


/* =========================================================
   FORM FOOTER
========================================================= */

.form-footer {

    margin-top: 28px;

    padding-top: 20px;

    border-top: 1px solid var(--border);

    display: flex;

    justify-content: flex-end;

    align-items: center;

    gap: 10px;
}

.cancel-button,
.submit-button {

    height: 42px;

    padding: 0 18px;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 600;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    cursor: pointer;

    transition: .2s;
}

.cancel-button {

    background: white;

    color: var(--muted);

    border: 1px solid var(--border);
}

.cancel-button:hover {

    background: #f6f9f7;

    color: var(--text);
}

.submit-button {

    border: none;

    background: var(--primary);

    color: white;
}

.submit-button:hover {

    background: var(--primary-dark);

    transform: translateY(-1px);
}


/* =========================================================
   MOBILE
========================================================= */

.sidebar-overlay {

    display: none;

    position: fixed;

    inset: 0;

    background: rgba(18,60,42,.45);

    z-index: 900;
}

@media(max-width:900px) {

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

@media(max-width:650px) {

    .form-grid {

        grid-template-columns: 1fr;
    }

    .form-group.full {

        grid-column: auto;
    }

    .profile-details {

        display: none;
    }

    .form-footer {

        flex-direction: column-reverse;
    }

    .cancel-button,
    .submit-button {

        width: 100%;
    }

    .status-options {

        flex-direction: column;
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

            Dashboard

        </a>


        <a
            href="../rooms/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-bed"></i>

            Rooms

        </a>


        <a
            href="../bookings/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-calendar-check"></i>

            Bookings

        </a>


        <a
            href="index.php"
            class="menu-link active"
        >

            <i class="fa-solid fa-spa"></i>

            Sauna & Wellness

        </a>


        <a
            href="../messages/index.php"
            class="menu-link"
        >

            <i class="fa-solid fa-envelope"></i>

            Messages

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

            Settings

        </a>


    </nav>


    <div class="sidebar-bottom">

        <a
            href="../logout.php"
            class="menu-link logout-link"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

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


<header class="topbar">


    <div class="topbar-left">


        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
        >

            <i class="fa-solid fa-bars"></i>

        </button>


        <div class="breadcrumb">

            Administration
            /
            <strong>Add Wellness</strong>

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


<section class="content">


<!-- =====================================================
     PAGE HEADER
===================================================== -->

<div class="page-header">

    <div class="page-kicker">
        Wellness Management
    </div>

    <h1>
        Add Wellness
    </h1>

    <p>
        Create a new sauna, massage or wellness experience.
    </p>

</div>


<!-- =====================================================
     FORM CARD
===================================================== -->

<div class="form-card">


    <div class="form-header">


        <div class="form-header-icon">

            <i class="fa-solid fa-spa"></i>

        </div>


        <div>

            <h2>
                Wellness Information
            </h2>

            <p>
                Enter the details that will appear throughout the system.
            </p>

        </div>


    </div>


    <?php if ($error !== ""): ?>

        <div class="alert error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <form
        method="POST"
        enctype="multipart/form-data"
    >


        <div class="form-grid">


            <!-- TITLE -->

            <div class="form-group">

                <label for="title">

                    Wellness Name
                    <span class="required">*</span>

                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= htmlspecialchars(
                        $_POST['title'] ?? ''
                    ) ?>"
                    placeholder="e.g. Sauna"
                    required
                >

                <div class="help-text">
                    Example: Sauna, Massage, Steam Bath.
                </div>

            </div>


            <!-- PRICE -->

            <div class="form-group">

                <label for="price">

                    Price
                    <span class="required">*</span>

                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    value="<?= htmlspecialchars(
                        $_POST['price'] ?? ''
                    ) ?>"
                    placeholder="15000"
                    min="0"
                    step="0.01"
                    required
                >

                <div class="help-text">
                    Enter the price in Rwandan Francs (RWF).
                </div>

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group full">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Describe the wellness experience..."
                ><?= htmlspecialchars(
                    $_POST['description'] ?? ''
                ) ?></textarea>

                <div class="help-text">
                    A short description helps guests understand the experience.
                </div>

            </div>


            <!-- STATUS -->

            <div class="form-group">

                <label>
                    Availability
                </label>


                <div class="status-options">


                    <div class="status-option">

                        <input
                            type="radio"
                            id="available"
                            name="status"
                            value="available"
                            <?= (
                                ($_POST['status']
                                ?? 'available')
                                === 'available'
                            )
                            ? 'checked'
                            : ''
                            ?>
                        >

                        <label
                            for="available"
                            class="status-label available"
                        >

                            <i class="fa-solid fa-circle-check"></i>

                            Available

                        </label>

                    </div>


                    <div class="status-option">

                        <input
                            type="radio"
                            id="unavailable"
                            name="status"
                            value="unavailable"
                            <?= (
                                ($_POST['status']
                                ?? '')
                                === 'unavailable'
                            )
                            ? 'checked'
                            : ''
                            ?>
                        >

                        <label
                            for="unavailable"
                            class="status-label unavailable"
                        >

                            <i class="fa-solid fa-circle-xmark"></i>

                            Unavailable

                        </label>

                    </div>


                </div>

            </div>


            <!-- IMAGE -->

            <div class="form-group">

                <label>
                    Wellness Image
                </label>


                <label
                    class="image-upload"
                    for="image"
                >

                    <i class="fa-solid fa-cloud-arrow-up"></i>

                    <strong>
                        Choose an image
                    </strong>

                    <span>
                        JPG, PNG or WEBP — maximum 5MB
                    </span>


                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >


                    <img
                        id="preview"
                        class="preview"
                        alt="Image preview"
                    >

                </label>


            </div>


        </div>


        <!-- FOOTER -->

        <div class="form-footer">


            <a
                href="index.php"
                class="cancel-button"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Cancel

            </a>


            <button
                type="submit"
                class="submit-button"
            >

                <i class="fa-solid fa-plus"></i>

                Add Wellness

            </button>


        </div>


    </form>


</div>


</section>


</main>


</div>


<script>

/* =========================================================
   MOBILE MENU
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


/* =========================================================
   IMAGE PREVIEW
========================================================= */

const imageInput =
    document.getElementById("image");

const preview =
    document.getElementById("preview");


imageInput.addEventListener(
    "change",
    function () {

        const file =
            this.files[0];

        if (!file) {

            preview.style.display = "none";

            preview.removeAttribute("src");

            return;
        }

        const reader =
            new fileReader();

        reader.onload =
            function (event) {

                preview.src =
                    event.target.result;

                preview.style.display =
                    "block";
            };

        reader.readAsDataURL(file);

    }
);

</script>


</body>

</html>
```
