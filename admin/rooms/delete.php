<?php

require_once "../../includes/db.php";

/* =====================================================
   GET ROOM ID
===================================================== */

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/* =====================================================
   GET ROOM IMAGE FIRST
===================================================== */

$stmt = $conn->prepare("
    SELECT image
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

    header("Location: index.php?error=notfound");
    exit;
}

$room = $result->fetch_assoc();

$stmt->close();


/* =====================================================
   DELETE ROOM
===================================================== */

$delete = $conn->prepare("
    DELETE FROM rooms
    WHERE id = ?
");

if (!$delete) {
    die("Database error: " . $conn->error);
}

$delete->bind_param("i", $id);


/* =====================================================
   EXECUTE DELETE
===================================================== */

if ($delete->execute()) {

    /*
     * Delete the room image from the server
     * after the database record has been deleted.
     */

    if (
        !empty($room["image"]) &&
        file_exists("../../images/rooms/" . $room["image"])
    ) {

        unlink(
            "../../images/rooms/" . $room["image"]
        );
    }

    $delete->close();

    header("Location: index.php?success=deleted");
    exit;

} else {

    $error = $delete->error;

    $delete->close();

    die("Unable to delete room: " . htmlspecialchars($error));
}