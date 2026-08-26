```php
<?php
session_start();

require_once "../../includes/db.php";

/*
|--------------------------------------------------------------------------
| ADMIN CHECK
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET WELLNESS ID
|--------------------------------------------------------------------------
*/

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET WELLNESS RECORD
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT id, title, image
    FROM wellness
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

$wellness = $result->fetch_assoc();

$stmt->close();


/*
|--------------------------------------------------------------------------
| DELETE RECORD
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    DELETE FROM wellness
    WHERE id = ?
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $stmt->close();


    /*
    |--------------------------------------------------------------------------
    | DELETE IMAGE
    |--------------------------------------------------------------------------
    */

    if (!empty($wellness['image'])) {

        $imagePath =
            "../../images/wellness/" .
            $wellness['image'];

        if (file_exists($imagePath)) {

            unlink($imagePath);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | REDIRECT
    |--------------------------------------------------------------------------
    */

    header(
        "Location: index.php?success=deleted"
    );

    exit;

} else {

    $error =
        urlencode(
            "Unable to delete wellness: " .
            $stmt->error
        );

    $stmt->close();

    header(
        "Location: index.php?error=" . $error
    );

    exit;
}
