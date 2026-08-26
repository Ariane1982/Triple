```php
<?php

session_start();

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
| delete.php is inside:
| admin/contact/delete.php
|
| Correct path:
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


/*
|--------------------------------------------------------------------------
| VALIDATE ID
|--------------------------------------------------------------------------
*/

if ($messageId <= 0) {

    header("Location: index.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| CHECK MESSAGE EXISTS
|--------------------------------------------------------------------------
*/

$check = $conn->prepare("
    SELECT id
    FROM contact_messages
    WHERE id = ?
    LIMIT 1
");


if (!$check) {

    header("Location: index.php?error=database");
    exit;

}


$check->bind_param("i", $messageId);

$check->execute();

$result = $check->get_result();

$exists = $result && $result->num_rows > 0;

$check->close();


if (!$exists) {

    header("Location: index.php?error=not_found");
    exit;

}


/*
|--------------------------------------------------------------------------
| DELETE MESSAGE
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare("
    DELETE FROM contact_messages
    WHERE id = ?
");


if (!$delete) {

    header("Location: index.php?error=database");
    exit;

}


$delete->bind_param("i", $messageId);

$success = $delete->execute();

$delete->close();


/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

if ($success) {

    header("Location: index.php?deleted=1");
    exit;

}


header("Location: index.php?error=delete_failed");
exit;

