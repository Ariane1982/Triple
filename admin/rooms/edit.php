<?php

require_once "../../includes/db.php";

/* =====================================================
   GET ROOM ID
===================================================== */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/* =====================================================
   GET EXISTING ROOM
===================================================== */

$stmt = $conn->prepare("
    SELECT
        id,
        room_name,
        description,
        price,
        image,
        status
    FROM rooms
    WHERE id = ?
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: index.php");
    exit;
}

$room = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   UPDATE ROOM
===================================================== */

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $room_name = trim($_POST["room_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $status = $_POST["status"] ?? "available";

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

        $newImage = $room["image"];

        /* =================================================
           IMAGE UPLOAD
        ================================================= */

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

                    $newImage =
                        "room_" .
                        time() .
                        "_" .
                        uniqid() .
                        "." .
                        $extension;

                    $uploadDirectory = "../../images/rooms/";

                    if (!is_dir($uploadDirectory)) {

                        mkdir(
                            $uploadDirectory,
                            0777,
                            true
                        );
                    }

                    $uploadPath =
                        $uploadDirectory . $newImage;

                    if (
                        !move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $uploadPath
                        )
                    ) {

                        $message = "The image could not be uploaded.";
                        $messageType = "error";

                        $newImage = $room["image"];
                    }
                }
            }
        }


        /* =================================================
           UPDATE DATABASE
        ================================================= */

        if ($messageType !== "error") {

            $sql = "
                UPDATE rooms
                SET
                    room_name = ?,
                    description = ?,
                    price = ?,
                    image = ?,
                    status = ?
                WHERE id = ?
            ";

            $update = $conn->prepare($sql);

            if (!$update) {

                $message =
                    "Database error: " .
                    $conn->error;

                $messageType = "error";

            } else {

                $price = (float) $price;

                $update->bind_param(
                    "ssdssi",
                    $room_name,
                    $description,
                    $price,
                    $newImage,
                    $status,
                    $id
                );

                if ($update->execute()) {

                    /* Delete old image only after successful update */

                    if (
                        $newImage !== $room["image"] &&
                        !empty($room["image"]) &&
                        file_exists(
                            "../../images/rooms/" . $room["image"]
                        )
                    ) {

                        unlink(
                            "../../images/rooms/" . $room["image"]
                        );
                    }

                    header("Location: index.php?success=updated");
                    exit;

                } else {

                    /* Remove newly uploaded image if update failed */

                    if (
                        $newImage !== $room["image"] &&
                        file_exists(
                            "../../images/rooms/" . $newImage
                        )
                    ) {

                        unlink(
                            "../../images/rooms/" . $newImage
                        );
                    }

                    $message =
                        "Database error: " .
                        $update->error;

                    $messageType = "error";
                }

                $update->close();
            }
        }
    }

    /* Keep entered values on error */

    $room["room_name"] = $room_name;
    $room["description"] = $description;
    $room["price"] = $price;
    $room["status"] = $status;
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

    <title>Edit Room | Triple Guest House</title>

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
            width: min(1000px, 92%);
            margin: 50px auto;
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
            background: #123c2a;
            color: #fff;
            padding: 11px 18px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card {
            background: #fff;
            padding: 40px;
            box-shadow: 0 15px 50px rgba(12,44,30,.08);
        }

        .card-heading {
            margin-bottom: 30px;
        }

        .card-heading small {
            color: #2f8055;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 600;
        }

        .card-heading h2 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 28px;
            margin-top: 7px;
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
            color: #405349;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce6df;
            background: #fbfdfb;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #26372e;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2f8055;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(47,128,85,.08);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .current-image {
            margin-top: 12px;
        }

        .current-image img {
            width: 180px;
            height: 120px;
            object-fit: cover;
            display: block;
            border: 1px solid #dce6df;
        }

        .current-image p {
            margin-top: 6px;
            color: #849189;
            font-size: 9px;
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
            padding: 14px 24px;
            border: none;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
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
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .card {
                padding: 25px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
            }

            .cancel-btn,
            .save-btn {
                width: 100%;
                text-align: center;
            }

        }

    </style>

</head>

<body>

<div class="page">

    <div class="topbar">

        <h1>
            Edit Room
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

        <div class="card-heading">

            <small>
                ROOM MANAGEMENT
            </small>

            <h2>
                Update Room Information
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
                        value="<?= htmlspecialchars($room['room_name']) ?>"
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
                        value="<?= htmlspecialchars($room['price']) ?>"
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
                    ><?= htmlspecialchars($room['description'] ?? '') ?></textarea>

                </div>


                <div class="form-group">

                    <label for="image">
                        Replace Room Image
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <?php if (!empty($room["image"])): ?>

                        <div class="current-image">

                            <img
                                src="../../images/rooms/<?= htmlspecialchars($room['image']) ?>"
                                alt="<?= htmlspecialchars($room['room_name']) ?>"
                            >

                            <p>
                                Current room image
                            </p>

                        </div>

                    <?php endif; ?>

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
                            <?= $room['status'] === 'available' ? 'selected' : '' ?>
                        >
                            Available
                        </option>

                        <option
                            value="unavailable"
                            <?= $room['status'] === 'unavailable' ? 'selected' : '' ?>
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
                    <i class="fa-solid fa-save"></i>
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>