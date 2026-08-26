
<?php

session_start();

require_once "../../includes/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$error = "";
$success = "";


/* =====================================================
   UPLOAD DIRECTORY
===================================================== */

$uploadDir = "../../images/gallery/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}


/* =====================================================
   HANDLE FORM SUBMISSION
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $status = trim($_POST["status"] ?? "available");


    /* -------------------------------------------------
       VALIDATE TITLE
    ------------------------------------------------- */

    if ($title === "") {

        $error = "Please enter a gallery image title.";

    }


    /* -------------------------------------------------
       VALIDATE CATEGORY
    ------------------------------------------------- */

    elseif (
        !in_array(
            $category,
            [
                "Rooms",
                "Sauna & Wellness",
                "Property",
                "Other"
            ],
            true
        )
    ) {

        $error = "Please select a valid gallery category.";

    }


    /* -------------------------------------------------
       VALIDATE STATUS
    ------------------------------------------------- */

    elseif (
        !in_array(
            $status,
            [
                "available",
                "unavailable"
            ],
            true
        )
    ) {

        $error = "Invalid status selected.";

    }


    /* -------------------------------------------------
       VALIDATE IMAGE
    ------------------------------------------------- */

    elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] === UPLOAD_ERR_NO_FILE
    ) {

        $error = "Please select an image to upload.";

    }


    elseif (
        $_FILES["image"]["error"] !== UPLOAD_ERR_OK
    ) {

        $error = "There was a problem uploading the image.";

    }


    else {

        $image = $_FILES["image"];


        /* -------------------------------------------------
           FILE SIZE
        ------------------------------------------------- */

        $maxSize = 5 * 1024 * 1024;

        if ($image["size"] > $maxSize) {

            $error =
                "Image is too large. Maximum size is 5MB.";

        }


        /* -------------------------------------------------
           CHECK IMAGE TYPE
        ------------------------------------------------- */

        else {

            $allowedTypes = [
                "image/jpeg",
                "image/png",
                "image/webp",
                "image/jpg"
            ];

            $fileInfo =
                finfo_open(FILEINFO_MIME_TYPE);

            $mimeType =
                finfo_file(
                    $fileInfo,
                    $image["tmp_name"]
                );

            finfo_close($fileInfo);


            if (
                !in_array(
                    $mimeType,
                    $allowedTypes,
                    true
                )
            ) {

                $error =
                    "Only JPG, JPEG, PNG and WEBP images are allowed.";

            }


            /* -------------------------------------------------
               PROCESS IMAGE
            ------------------------------------------------- */

            else {

                $extensionMap = [
                    "image/jpeg" => "jpg",
                    "image/png"  => "png",
                    "image/webp" => "webp"
                ];

                $extension =
                    $extensionMap[$mimeType] ?? "jpg";


                /*
                 * Generate a unique filename.
                 */

                $fileName =
                    "gallery_" .
                    date("YmdHis") .
                    "_" .
                    bin2hex(random_bytes(4)) .
                    "." .
                    $extension;


                $destination =
                    $uploadDir . $fileName;


                /* -------------------------------------------------
                   MOVE FILE
                ------------------------------------------------- */

                if (
                    !move_uploaded_file(
                        $image["tmp_name"],
                        $destination
                    )
                ) {

                    $error =
                        "Unable to save the uploaded image.";

                }


                /* -------------------------------------------------
                   SAVE TO DATABASE
                ------------------------------------------------- */

                else {

                    $stmt = $conn->prepare("
                        INSERT INTO gallery
                        (
                            title,
                            description,
                            image,
                            category,
                            status
                        )
                        VALUES
                        (?, ?, ?, ?, ?)
                    ");


                    if (!$stmt) {

                        /*
                         * Remove uploaded file if database
                         * preparation fails.
                         */

                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $error =
                            "Database error: " .
                            $conn->error;

                    }

                    else {

                        $stmt->bind_param(
                            "sssss",
                            $title,
                            $description,
                            $fileName,
                            $category,
                            $status
                        );


                        if ($stmt->execute()) {

                            $stmt->close();

                            header(
                                "Location: index.php?success=added"
                            );

                            exit;

                        }


                        /*
                         * Database insert failed.
                         */

                        $error =
                            "Database error: " .
                            $stmt->error;

                        $stmt->close();


                        /*
                         * Remove uploaded image
                         * when database insert fails.
                         */

                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                    }

                }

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

<title>
    Add Gallery Image | Triple Guest House Admin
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


/* =====================================================
   LAYOUT
===================================================== */

.admin-wrapper {

    min-height: 100vh;

    display: flex;
}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {

    width: 250px;

    min-height: 100vh;

    background: #123c2a;

    position: fixed;

    left: 0;

    top: 0;

    bottom: 0;

    padding: 25px 18px;

    z-index: 1000;
}


.sidebar-logo {

    text-align: center;

    padding-bottom: 25px;

    margin-bottom: 25px;

    border-bottom:
        1px solid rgba(255,255,255,.12);
}


.sidebar-logo img {

    width: 145px;

    max-height: 60px;

    object-fit: contain;
}


.sidebar-title {

    margin-top: 8px;

    color: #bde3cc;

    font-size: 9px;

    letter-spacing: 3px;

    text-transform: uppercase;
}


/* =====================================================
   SIDEBAR MENU
===================================================== */

.sidebar-menu {

    display: flex;

    flex-direction: column;

    gap: 5px;
}


.sidebar-menu a {

    color: #c7d8ce;

    text-decoration: none;

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 13px 15px;

    border-radius: 4px;

    font-size: 11px;

    transition: .25s;
}


.sidebar-menu a i {

    width: 18px;

    text-align: center;
}


.sidebar-menu a:hover {

    color: #fff;

    background:
        rgba(255,255,255,.08);
}


.sidebar-menu a.active {

    background: #2f8055;

    color: #fff;
}


/* =====================================================
   MAIN
===================================================== */

.main-content {

    width: calc(100% - 250px);

    margin-left: 250px;

    min-height: 100vh;
}


/* =====================================================
   TOPBAR
===================================================== */

.topbar {

    height: 75px;

    padding: 0 35px;

    background: #fff;

    border-bottom:
        1px solid #e4ebe6;

    display: flex;

    align-items: center;

    justify-content: space-between;

    position: sticky;

    top: 0;

    z-index: 100;
}


.page-title {

    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 25px;
}


.page-subtitle {

    color: #89958e;

    font-size: 9px;

    margin-top: 2px;
}


.admin-profile {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #123c2a;

    font-size: 10px;

    font-weight: 600;
}


.admin-profile i {

    width: 35px;

    height: 35px;

    border-radius: 50%;

    background: #e9f3ed;

    color: #2f8055;

    display: flex;

    align-items: center;

    justify-content: center;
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

.content-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 28px;
}


.content-heading small {

    color: #2f8055;

    font-size: 8px;

    letter-spacing: 3px;

    font-weight: 600;
}


.content-heading h2 {

    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 30px;

    margin-top: 5px;
}


/* =====================================================
   BACK BUTTON
===================================================== */

.back-button {

    color: #506058;

    background: #fff;

    border: 1px solid #dfe7e2;

    text-decoration: none;

    padding: 12px 17px;

    font-size: 10px;

    display: inline-flex;

    align-items: center;

    gap: 8px;

    transition: .25s;
}


.back-button:hover {

    border-color: #2f8055;

    color: #2f8055;
}


/* =====================================================
   FORM CARD
===================================================== */

.form-card {

    background: #fff;

    border: 1px solid #e4ebe6;

    max-width: 950px;

    padding: 35px;
}


.form-intro {

    padding-bottom: 25px;

    margin-bottom: 28px;

    border-bottom:
        1px solid #edf1ee;
}


.form-intro small {

    color: #2f8055;

    font-size: 8px;

    letter-spacing: 2px;

    font-weight: 600;
}


.form-intro h3 {

    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 24px;

    margin-top: 5px;
}


.form-intro p {

    color: #89958e;

    font-size: 10px;

    line-height: 1.7;

    margin-top: 5px;
}


/* =====================================================
   ERROR
===================================================== */

.alert-error {

    background: #fff1f1;

    border-left: 4px solid #a65353;

    color: #8c4545;

    padding: 14px 17px;

    font-size: 10px;

    margin-bottom: 25px;

    display: flex;

    align-items: center;

    gap: 10px;
}


/* =====================================================
   FORM GRID
===================================================== */

.form-grid {

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 22px;
}


.form-group {

    display: flex;

    flex-direction: column;
}


.form-group.full {

    grid-column: 1 / -1;
}


.form-group label {

    color: #425148;

    font-size: 9px;

    font-weight: 600;

    margin-bottom: 8px;
}


.required {

    color: #a65353;
}


.form-group input,
.form-group select,
.form-group textarea {

    width: 100%;

    border: 1px solid #dce5df;

    background: #fff;

    color: #26372e;

    outline: none;

    font-family: "Poppins", sans-serif;

    font-size: 10px;

    transition: .25s;
}


.form-group input,
.form-group select {

    height: 44px;

    padding: 0 14px;
}


.form-group textarea {

    min-height: 120px;

    padding: 13px 14px;

    resize: vertical;
}


.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {

    border-color: #2f8055;

    box-shadow:
        0 0 0 3px rgba(47,128,85,.08);
}


.form-help {

    color: #919b95;

    font-size: 8px;

    margin-top: 6px;

    line-height: 1.6;
}


/* =====================================================
   UPLOAD AREA
===================================================== */

.upload-box {

    border: 1px dashed #b9cfc1;

    background: #f8fbf9;

    min-height: 220px;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    cursor: pointer;

    transition: .25s;

    position: relative;

    overflow: hidden;
}


.upload-box:hover {

    border-color: #2f8055;

    background: #f3f9f5;
}


.upload-content {

    padding: 30px;
}


.upload-icon {

    width: 60px;

    height: 60px;

    margin: 0 auto 13px;

    border-radius: 50%;

    background: #e9f3ed;

    color: #2f8055;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 21px;
}


.upload-content strong {

    display: block;

    color: #123c2a;

    font-size: 11px;

    margin-bottom: 5px;
}


.upload-content span {

    display: block;

    color: #89958e;

    font-size: 8px;
}


#image {

    display: none;
}


.preview {

    display: none;

    position: absolute;

    inset: 0;

    background: #fff;
}


.preview img {

    width: 100%;

    height: 100%;

    object-fit: contain;
}


.remove-preview {

    position: absolute;

    top: 10px;

    right: 10px;

    width: 32px;

    height: 32px;

    border: none;

    background: #a65353;

    color: #fff;

    border-radius: 50%;

    cursor: pointer;

    z-index: 2;
}


/* =====================================================
   FORM ACTIONS
===================================================== */

.form-actions {

    display: flex;

    justify-content: flex-end;

    gap: 12px;

    padding-top: 28px;

    margin-top: 30px;

    border-top:
        1px solid #edf1ee;
}


.cancel-button {

    padding: 13px 22px;

    border: 1px solid #dce5df;

    background: #fff;

    color: #647068;

    text-decoration: none;

    font-size: 10px;

    font-weight: 600;
}


.save-button {

    padding: 13px 24px;

    border: none;

    background: #123c2a;

    color: #fff;

    font-family: "Poppins", sans-serif;

    font-size: 10px;

    font-weight: 600;

    cursor: pointer;

    display: inline-flex;

    align-items: center;

    gap: 8px;

    transition: .25s;
}


.save-button:hover {

    background: #2f8055;
}


/* =====================================================
   MOBILE MENU
===================================================== */

.mobile-menu {

    display: none;

    border: none;

    background: transparent;

    color: #123c2a;

    font-size: 20px;

    cursor: pointer;
}


/* =====================================================
   RESPONSIVE
===================================================== */

@media(max-width:900px) {

    .sidebar {

        transform: translateX(-100%);

        transition: .3s;
    }


    .sidebar.mobile-open {

        transform: translateX(0);
    }


    .main-content {

        margin-left: 0;

        width: 100%;
    }


    .mobile-menu {

        display: block;
    }

}


@media(max-width:700px) {

    .content {

        padding: 25px 18px;
    }


    .topbar {

        padding: 0 18px;
    }


    .form-card {

        padding: 22px;
    }


    .form-grid {

        grid-template-columns: 1fr;
    }


    .form-group.full {

        grid-column: auto;
    }


    .content-header {

        align-items: flex-start;

        gap: 15px;

        flex-direction: column;
    }


    .back-button {

        width: 100%;

        justify-content: center;
    }


    .admin-profile {

        display: none;
    }


    .form-actions {

        flex-direction: column-reverse;
    }


    .cancel-button,
    .save-button {

        width: 100%;

        justify-content: center;

        text-align: center;
    }

}

</style>

</head>


<body>


<div class="admin-wrapper">


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside
    class="sidebar"
    id="sidebar"
>


    <div class="sidebar-logo">

        <img
            src="../../images/logo.jpeg"
            alt="Triple Guest House"
        >

        <div class="sidebar-title">
            Administration
        </div>

    </div>


    <nav class="sidebar-menu">


        <a href="../dashboard.php">

            <i class="fa-solid fa-chart-line"></i>

            Dashboard

        </a>


        <a href="../rooms/index.php">

            <i class="fa-solid fa-bed"></i>

            Rooms

        </a>


        <a href="../wellness/index.php">

            <i class="fa-solid fa-spa"></i>

            Sauna & Wellness

        </a>


        <a
            href="index.php"
            class="active"
        >

            <i class="fa-solid fa-images"></i>

            Gallery

        </a>


        <a href="../bookings/index.php">

            <i class="fa-solid fa-calendar-check"></i>

            Bookings

        </a>


        <a href="../users/index.php">

            <i class="fa-solid fa-users"></i>

            Users

        </a>


        <a href="../settings.php">

            <i class="fa-solid fa-gear"></i>

            Settings

        </a>


        <a href="../logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>


    </nav>

</aside>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="main-content">


    <!-- TOPBAR -->

    <header class="topbar">


        <div
            style="
                display:flex;
                align-items:center;
                gap:15px;
            "
        >

            <button
                class="mobile-menu"
                id="mobileMenu"
                type="button"
            >

                <i class="fa-solid fa-bars"></i>

            </button>


            <div>

                <div class="page-title">
                    Add Gallery Image
                </div>

                <div class="page-subtitle">
                    Upload and organize your gallery
                </div>

            </div>

        </div>


        <div class="admin-profile">

            <i class="fa-solid fa-user"></i>

            Administrator

        </div>


    </header>


    <!-- =================================================
         CONTENT
    ================================================= -->

    <section class="content">


        <div class="content-header">


            <div class="content-heading">

                <small>
                    MEDIA MANAGEMENT
                </small>

                <h2>
                    Add Gallery Image
                </h2>

            </div>


            <a
                href="index.php"
                class="back-button"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Back to Gallery

            </a>


        </div>


        <!-- FORM -->

        <div class="form-card">


            <div class="form-intro">

                <small>
                    GALLERY
                </small>

                <h3>
                    Upload a New Image
                </h3>

                <p>
                    Add photos of your rooms, sauna,
                    wellness facilities and property
                    to showcase Triple Guest House.
                </p>

            </div>


            <?php if ($error !== ""): ?>

                <div class="alert-error">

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

                            Image Title
                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                            placeholder="e.g. Deluxe Room"
                            required
                        >

                    </div>


                    <!-- CATEGORY -->

                    <div class="form-group">

                        <label for="category">

                            Category
                            <span class="required">*</span>

                        </label>

                        <select
                            id="category"
                            name="category"
                            required
                        >

                            <option value="">
                                Select Category
                            </option>

                            <option
                                value="Rooms"
                                <?= (
                                    ($_POST['category'] ?? '')
                                    === 'Rooms'
                                ) ? 'selected' : '' ?>
                            >
                                Rooms
                            </option>

                            <option
                                value="Sauna & Wellness"
                                <?= (
                                    ($_POST['category'] ?? '')
                                    === 'Sauna & Wellness'
                                ) ? 'selected' : '' ?>
                            >
                                Sauna & Wellness
                            </option>

                            <option
                                value="Property"
                                <?= (
                                    ($_POST['category'] ?? '')
                                    === 'Property'
                                ) ? 'selected' : '' ?>
                            >
                                Property
                            </option>

                            <option
                                value="Other"
                                <?= (
                                    ($_POST['category'] ?? '')
                                    === 'Other'
                                ) ? 'selected' : '' ?>
                            >
                                Other
                            </option>

                        </select>

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label for="status">

                            Status

                        </label>

                        <select
                            id="status"
                            name="status"
                        >

                            <option
                                value="available"
                                <?= (
                                    ($_POST['status'] ?? 'available')
                                    === 'available'
                                ) ? 'selected' : '' ?>
                            >
                                Available
                            </option>

                            <option
                                value="unavailable"
                                <?= (
                                    ($_POST['status'] ?? '')
                                    === 'unavailable'
                                ) ? 'selected' : '' ?>
                            >
                                Unavailable
                            </option>

                        </select>

                    </div>


                    <!-- DESCRIPTION -->

                    <div class="form-group full">

                        <label for="description">

                            Description

                        </label>

                        <textarea
                            id="description"
                            name="description"
                            placeholder="Describe this image..."
                        ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                        <div class="form-help">

                            Optional. This can help describe
                            the image internally and can also
                            be used on the frontend gallery.

                        </div>

                    </div>


                    <!-- IMAGE -->

                    <div class="form-group full">

                        <label for="image">

                            Gallery Image
                            <span class="required">*</span>

                        </label>


                        <div
                            class="upload-box"
                            id="uploadBox"
                        >


                            <div
                                class="upload-content"
                                id="uploadContent"
                            >

                                <div class="upload-icon">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>

                                </div>

                                <strong>
                                    Click to upload an image
                                </strong>

                                <span>
                                    JPG, JPEG, PNG or WEBP
                                    · Maximum 5MB
                                </span>

                            </div>


                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                required
                            >


                            <div
                                class="preview"
                                id="preview"
                            >

                                <button
                                    type="button"
                                    class="remove-preview"
                                    id="removePreview"
                                    title="Remove image"
                                >

                                    <i class="fa-solid fa-xmark"></i>

                                </button>


                                <img
                                    id="previewImage"
                                    src=""
                                    alt="Image Preview"
                                >

                            </div>


                        </div>


                        <div class="form-help">

                            Use a clear, high-quality image.
                            Recommended landscape images work
                            especially well for the frontend gallery.

                        </div>

                    </div>


                </div>


                <!-- ACTIONS -->

                <div class="form-actions">


                    <a
                        href="index.php"
                        class="cancel-button"
                    >

                        Cancel

                    </a>


                    <button
                        type="submit"
                        class="save-button"
                    >

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        Upload Gallery Image

                    </button>


                </div>


            </form>


        </div>


    </section>


</main>


</div>


<script>

/* =====================================================
   MOBILE MENU
===================================================== */

const mobileMenu =
    document.getElementById("mobileMenu");

const sidebar =
    document.getElementById("sidebar");

if (mobileMenu) {

    mobileMenu.addEventListener(
        "click",
        function () {

            sidebar.classList.toggle(
                "mobile-open"
            );

        }
    );

}


/* =====================================================
   IMAGE UPLOAD
===================================================== */

const uploadBox =
    document.getElementById("uploadBox");

const imageInput =
    document.getElementById("image");

const preview =
    document.getElementById("preview");

const previewImage =
    document.getElementById("previewImage");

const uploadContent =
    document.getElementById("uploadContent");

const removePreview =
    document.getElementById("removePreview");


/*
 * Clicking the upload area opens
 * the file picker.
 */

uploadBox.addEventListener(
    "click",
    function (event) {

        if (
            event.target === removePreview ||
            removePreview.contains(event.target)
        ) {

            return;

        }

        imageInput.click();

    }
);


/*
 * Display selected image.
 */

imageInput.addEventListener(
    "change",
    function () {

        const file =
            this.files[0];

        if (!file) {
            return;
        }


        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];


        if (
            !allowedTypes.includes(
                file.type
            )
        ) {

            alert(
                "Please select a JPG, PNG or WEBP image."
            );

            this.value = "";

            return;

        }


        if (
            file.size > 5 * 1024 * 1024
        ) {

            alert(
                "Image must be smaller than 5MB."
            );

            this.value = "";

            return;

        }


        const reader =
            new fileReader();


        reader.onload =
            function (event) {

                previewImage.src =
                    event.target.result;

                uploadContent.style.display =
                    "none";

                preview.style.display =
                    "block";

            };


        reader.readAsDataURL(file);

    }
);


/*
 * Remove selected image.
 */

removePreview.addEventListener(
    "click",
    function (event) {

        event.stopPropagation();

        imageInput.value = "";

        previewImage.src = "";

        preview.style.display =
            "none";

        uploadContent.style.display =
            "block";

    }
);

</script>


</body>

</html>

