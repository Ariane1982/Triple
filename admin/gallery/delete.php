
<?php

session_start();

require_once "../../includes/db.php";

/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET GALLERY ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php?error=invalid_id");
    exit;
}


/*
|--------------------------------------------------------------------------
| FETCH IMAGE BEFORE DELETE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT image
    FROM gallery
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    $stmt->close();

    header("Location: index.php?error=not_found");
    exit;
}

$gallery = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| DELETE DATABASE RECORD
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare("
    DELETE FROM gallery
    WHERE id = ?
");

if (!$delete) {
    die("Database error: " . $conn->error);
}

$delete->bind_param("i", $id);

if (!$delete->execute()) {

    $error = $delete->error;

    $delete->close();

    die("Database error: " . htmlspecialchars($error));
}

$delete->close();


/*
|--------------------------------------------------------------------------
| DELETE IMAGE FILE
|--------------------------------------------------------------------------
*/

if (!empty($gallery['image'])) {

    $imagePath =
        "../../images/gallery/" .
        $gallery['image'];

    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}


/*
|--------------------------------------------------------------------------
| RETURN TO GALLERY
|--------------------------------------------------------------------------
*/

header("Location: index.php?success=deleted");
exit;

