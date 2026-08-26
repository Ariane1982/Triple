<?php

require_once "../../includes/db.php";

$message = "";
$messageType = "";

/* =====================================================
   HANDLE FORM SUBMISSION
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $room_name  = trim($_POST["room_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price      = trim($_POST["price"] ?? "");
    $status     = $_POST["status"] ?? "available";

    /* ===============================
       VALIDATION
    =============================== */

    if ($room_name === "") {

        $message = "Please enter the room name.";
        $messageType = "error";

    } elseif ($price === "" || !is_numeric($price)) {

        $message = "Please enter a valid room price.";
        $messageType = "error";

    } elseif (!in_array($status, ["available", "unavailable"])) {

        $message = "Invalid room status.";
        $messageType = "error";

    } else {

        /* ===============================
           IMAGE UPLOAD
        =============================== */

        $imageName = null;

        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {

                $message = "There was a problem uploading the image.";
                $messageType = "error";

            } else {

                $allowedTypes = [
                    "image/jpeg",
                    "image/png",
                    "image/webp",
                    "image/jpg"
                ];

                $fileType = mime_content_type(
                    $_FILES["image"]["tmp_name"]
                );

                if (!in_array($fileType, $allowedTypes)) {

                    $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
                    $messageType = "error";

                } else {

                    $extension = strtolower(
                        pathinfo(
                            $_FILES["image"]["name"],
                            PATHINFO_EXTENSION
                        )
                    );

                    $imageName =
                        "room_" .
                        time() .
                        "_" .
                        uniqid() .
                        "." .
                        $extension;

                    /*
                     * admin/rooms/
                     *     add.php
                     *
                     * images folder:
                     *     project/images/rooms/
                     *
                     * Therefore:
                     * ../../images/rooms/
                     */

                    $uploadDirectory =
                        "../../images/rooms/";

                    if (!is_dir($uploadDirectory)) {

                        mkdir(
                            $uploadDirectory,
                            0777,
                            true
                        );
                    }

                    $uploadPath =
                        $uploadDirectory .
                        $imageName;

                    if (
                        !move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $uploadPath
                        )
                    ) {

                        $message =
                            "The image could not be uploaded.";

                        $messageType = "error";

                        $imageName = null;
                    }
                }
            }
        }


        /* ===============================
           INSERT ROOM
        =============================== */

        if ($messageType !== "error") {

            $sql = "
                INSERT INTO rooms
                (
                    room_name,
                    description,
                    price,
                    image,
                    status
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {

                $message =
                    "Database error: " .
                    $conn->error;

                $messageType = "error";

            } else {

                $price = (float) $price;

                $stmt->bind_param(
                    "ssdss",
                    $room_name,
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

                    /* Delete uploaded image if database insert fails */

                    if (
                        $imageName !== null &&
                        file_exists(
                            "../../images/rooms/" . $imageName
                        )
                    ) {

                        unlink(
                            "../../images/rooms/" . $imageName
                        );
                    }

                    $message =
                        "Database error: " .
                        $stmt->error;

                    $messageType = "error";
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Room | Triple Guest House</title>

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
            background: #f6f9f6;
            color: #26372e;
        }

        a {
            text-decoration: none;
        }

        .page {
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 34px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            background: #123c2a;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
        }

        .card {
            background: #fff;
            padding: 40px;
            box-shadow: 0 15px 50px rgba(12,44,30,.08);
        }

        .card-title {
            margin-bottom: 30px;
        }

        .card-title small {
            color: #2f8055;
            letter-spacing: 3px;
            font-size: 9px;
            font-weight: 600;
        }

        .card-title h2 {
            margin-top: 7px;
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 8px;
            font-size: 11px;
            font-weight: 600;
            color: #405349;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce6df;
            background: #fbfdfb;
            outline: none;
            color: #26372e;
            font-family: inherit;
            font-size: 12px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2f8055;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(47,128,85,.08);
        }

        .image-help {
            margin-top: 7px;
            font-size: 9px;
            color: #849189;
        }

        .message {
            padding: 14px 16px;
            margin-bottom: 25px;
            font-size: 11px;
        }

        .message.error {
            background: #fff0f0;
            color: #a52828;
            border-left: 4px solid #c0392b;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e4ece6;
        }

        .cancel-btn,
        .save-btn {
            border: none;
            padding: 14px 25px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
        }

        .cancel-btn {
            background: #edf2ee;
            color: #405349;
        }

        .save-btn {
            background: #2f8055;
            color: #fff;
        }

        .save-btn:hover {
            background: #123c2a;
        }

        @media(max-width: 700px) {

            .page {
                margin: 25px auto;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .card {
                padding: 25px 18px;
            }

            .form-actions {
                flex-direction: column;
            }

            .cancel-btn,
            .save-btn {
                width: 100%;
            }
        }

    </style>

</head>

<body>

<div class="page">

    <div class="topbar">

        <h1>
            Add New Room
        </h1>

        <a
            href="index.php"
            class="back-btn"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Back to Rooms
        </a>

    </div>


    <div class="card">

        <div class="card-title">

            <small>
                ROOM MANAGEMENT
            </small>

            <h2>
                Room Information
            </h2>

        </div>


        <?php if ($message !== ""): ?>

            <div class="message <?= htmlspecialchars($messageType) ?>">

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="form-grid">


                <div class="form-group">

                    <label for="room_name">
                        Room Name *
                    </label>

                    <input
                        type="text"
                        id="room_name"
                        name="room_name"
                        placeholder="e.g. Deluxe Room"
                        value="<?= htmlspecialchars($_POST['room_name'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="price">
                        Price Per Night (RWF) *
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        step="0.01"
                        placeholder="e.g. 75000"
                        value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group full">

                    <label for="description">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Describe the room..."
                    ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                </div>


                <div class="form-group">

                    <label for="image">
                        Room Image
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <div class="image-help">
                        JPG, JPEG, PNG or WEBP
                    </div>

                </div>


                <div class="form-group">

                    <label for="status">
                        Room Status *
                    </label>

                    <select
                        id="status"
                        name="status"
                    >

                        <option
                            value="available"
                            <?= (($_POST['status'] ?? 'available') === 'available') ? 'selected' : '' ?>
                        >
                            Available
                        </option>

                        <option
                            value="unavailable"
                            <?= (($_POST['status'] ?? '') === 'unavailable') ? 'selected' : '' ?>
                        >
                            Unavailable
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-actions">

                <a
                    href="index.php"
                    class="cancel-btn"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="save-btn"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add Room
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>