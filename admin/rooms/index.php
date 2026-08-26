
<?php
session_start();

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTION
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DATABASE
|--------------------------------------------------------------------------
*/
require_once "../../includes/db.php";


/*
|--------------------------------------------------------------------------
| FETCH ROOMS
|--------------------------------------------------------------------------
*/
$sql = "SELECT * FROM rooms ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Error loading rooms: " . $conn->error);
}


/*
|--------------------------------------------------------------------------
| ROOM COUNT
|--------------------------------------------------------------------------
*/
$countResult = $conn->query("SELECT COUNT(*) AS total FROM rooms");
$totalRooms = 0;

if ($countResult) {
    $countRow = $countResult->fetch_assoc();
    $totalRooms = $countRow['total'];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Rooms | Triple Guest House Admin</title>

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

body {
    font-family: "Poppins", sans-serif;
    background: #f5f8f6;
    color: #26372e;
}

a {
    text-decoration: none;
}


/* =========================================================
   LAYOUT
========================================================= */

.admin-wrapper {
    min-height: 100vh;
}


/* =========================================================
   TOP NAVBAR
========================================================= */

.topbar {
    height: 75px;
    background: #123c2a;
    color: #fff;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 35px;

    box-shadow:
        0 5px 25px rgba(0,0,0,.12);
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    width: 40px;
    height: 40px;

    background: #2f8055;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 16px;
}

.brand-text h2 {
    font-family: "Playfair Display", serif;
    font-size: 20px;
}

.brand-text span {
    display: block;

    color: #bde3cc;

    font-size: 8px;

    letter-spacing: 2px;

    margin-top: 2px;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.view-site {
    color: #dce8e1;
    font-size: 10px;
    letter-spacing: .5px;
}

.view-site:hover {
    color: #fff;
}

.logout {
    color: #fff;
    background: rgba(255,255,255,.1);

    padding: 10px 15px;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 1px;

    transition: .3s;
}

.logout:hover {
    background: #fff;
    color: #123c2a;
}


/* =========================================================
   MAIN
========================================================= */

.main {
    padding: 40px;
    max-width: 1400px;
    margin: auto;
}


/* =========================================================
   PAGE HEADER
========================================================= */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;

    margin-bottom: 30px;
}

.page-title small {
    color: #2f8055;

    font-size: 9px;

    letter-spacing: 3px;

    font-weight: 600;
}

.page-title h1 {
    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 38px;

    margin-top: 6px;
}

.page-title p {
    color: #7c8982;

    font-size: 11px;

    margin-top: 5px;
}


/* =========================================================
   ADD BUTTON
========================================================= */

.add-button {
    display: inline-flex;

    align-items: center;

    gap: 9px;

    background: #2f8055;

    color: #fff;

    padding: 14px 20px;

    font-size: 10px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: 1px;

    transition: .3s;
}

.add-button:hover {
    background: #123c2a;
}


/* =========================================================
   STAT CARD
========================================================= */

.stat-card {
    background: #fff;

    padding: 22px 25px;

    margin-bottom: 25px;

    border-left: 4px solid #2f8055;

    box-shadow:
        0 8px 30px rgba(12,44,30,.06);

    width: 220px;
}

.stat-card small {
    display: block;

    color: #7c8982;

    font-size: 8px;

    letter-spacing: 2px;

    text-transform: uppercase;
}

.stat-card strong {
    display: block;

    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 30px;

    margin-top: 5px;
}


/* =========================================================
   TABLE CARD
========================================================= */

.table-card {
    background: #fff;

    box-shadow:
        0 10px 40px rgba(12,44,30,.07);

    overflow: hidden;
}

.table-header {
    padding: 22px 25px;

    border-bottom: 1px solid #e6ede8;

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.table-header h3 {
    font-family: "Playfair Display", serif;

    color: #123c2a;

    font-size: 22px;
}

.table-header span {
    color: #89958e;

    font-size: 9px;
}


/* =========================================================
   TABLE
========================================================= */

.table-wrapper {
    width: 100%;

    overflow-x: auto;
}

table {
    width: 100%;

    border-collapse: collapse;

    min-width: 850px;
}

thead {
    background: #f1f6f2;
}

th {
    text-align: left;

    color: #526159;

    font-size: 9px;

    text-transform: uppercase;

    letter-spacing: 1px;

    padding: 15px 20px;

    white-space: nowrap;
}

td {
    padding: 17px 20px;

    border-top: 1px solid #edf1ee;

    color: #536159;

    font-size: 11px;

    vertical-align: middle;
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: #f8fbf9;
}


/* =========================================================
   ROOM IMAGE
========================================================= */

.room-image {
    width: 90px;

    height: 65px;

    object-fit: cover;

    display: block;

    background: #edf3ef;
}

.no-image {
    width: 90px;
    height: 65px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #edf3ef;

    color: #8a978f;

    font-size: 20px;
}


/* =========================================================
   ROOM NAME
========================================================= */

.room-name {
    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 16px;

    font-weight: 600;
}

.room-description {
    max-width: 300px;

    color: #7d8982;

    font-size: 10px;

    line-height: 1.6;

    margin-top: 4px;
}


/* =========================================================
   PRICE
========================================================= */

.price {
    color: #2f8055;

    font-weight: 600;

    white-space: nowrap;
}


/* =========================================================
   STATUS
========================================================= */

.status {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 10px;

    font-size: 8px;

    font-weight: 600;

    text-transform: uppercase;

    letter-spacing: .5px;
}

.status::before {
    content: "";

    width: 6px;
    height: 6px;

    border-radius: 50%;
}

.status.available {
    background: #eaf6ee;
    color: #277247;
}

.status.available::before {
    background: #2f8055;
}

.status.unavailable {
    background: #fbeeee;
    color: #a54848;
}

.status.unavailable::before {
    background: #b95c5c;
}


/* =========================================================
   ACTIONS
========================================================= */

.actions {
    display: flex;

    gap: 7px;
}

.action {
    width: 34px;
    height: 34px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #dce6df;

    color: #587064;

    background: #fff;

    font-size: 11px;

    transition: .3s;
}

.action:hover {
    background: #123c2a;
    border-color: #123c2a;
    color: #fff;
}

.action.delete:hover {
    background: #a54848;
    border-color: #a54848;
}


/* =========================================================
   EMPTY
========================================================= */

.empty {
    padding: 70px 20px;

    text-align: center;
}

.empty-icon {
    width: 60px;
    height: 60px;

    margin: 0 auto 15px;

    background: #edf5ef;

    color: #2f8055;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;
}

.empty h3 {
    color: #123c2a;

    font-family: "Playfair Display", serif;

    font-size: 22px;
}

.empty p {
    color: #89958e;

    font-size: 10px;

    margin: 7px 0 20px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 700px) {

    .topbar {
        padding: 0 18px;
    }

    .brand-text {
        display: none;
    }

    .view-site {
        display: none;
    }

    .main {
        padding: 25px 15px;
    }

    .page-header {
        align-items: flex-start;

        flex-direction: column;

        gap: 20px;
    }

    .page-title h1 {
        font-size: 32px;
    }

    .stat-card {
        width: 100%;
    }

}

</style>

</head>


<body>

<div class="admin-wrapper">


    <!-- =====================================================
         TOP BAR
    ====================================================== -->

    <header class="topbar">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-hotel"></i>
            </div>

            <div class="brand-text">

                <h2>
                    Triple Guest House
                </h2>

                <span>
                    ADMINISTRATION
                </span>

            </div>

        </div>


        <div class="topbar-right">

            <a href="../../index.html"
               target="_blank"
               class="view-site">

                <i class="fa-solid fa-arrow-up-right-from-square"></i>

                View Website

            </a>


            <a href="../logout.php"
               class="logout">

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>

    </header>



    <!-- =====================================================
         MAIN
    ====================================================== -->

    <main class="main">


        <!-- PAGE HEADER -->

        <div class="page-header">

            <div class="page-title">

                <small>
                    ADMINISTRATION
                </small>

                <h1>
                    Rooms
                </h1>

                <p>
                    Manage your guest house rooms and availability.
                </p>

            </div>


            <a href="add.php"
               class="add-button">

                <i class="fa-solid fa-plus"></i>

                Add New Room

            </a>

        </div>



        <!-- =================================================
             STAT
        ================================================== -->

        <div class="stat-card">

            <small>
                Total Rooms
            </small>

            <strong>
                <?= (int)$totalRooms ?>
            </strong>

        </div>



        <!-- =================================================
             TABLE
        ================================================== -->

        <div class="table-card">


            <div class="table-header">

                <h3>
                    All Rooms
                </h3>

                <span>
                    <?= (int)$totalRooms ?> room(s)
                </span>

            </div>



            <?php if ($result->num_rows > 0): ?>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Image
                                </th>

                                <th>
                                    Room
                                </th>

                                <th>
                                    Description
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Availability
                                </th>

                                <th>
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php while ($room = $result->fetch_assoc()): ?>

                            <tr>


                                <!-- IMAGE -->

                                <td>

                                    <?php
                                    $image = !empty($room['image'])
                                        ? $room['image']
                                        : '';
                                    ?>

                                    <?php if ($image): ?>

                                        <img
                                            src="../../<?= htmlspecialchars($image) ?>"
                                            alt="<?= htmlspecialchars($room['name'] ?? 'Room') ?>"
                                            class="room-image"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div
                                            class="no-image"
                                            style="display:none;">

                                            <i class="fa-solid fa-image"></i>

                                        </div>

                                    <?php else: ?>

                                        <div class="no-image">

                                            <i class="fa-solid fa-image"></i>

                                        </div>

                                    <?php endif; ?>

                                </td>



                                <!-- ROOM -->

                                <td>

                                    <div class="room-name">

                                        <?= htmlspecialchars(
                                            $room['name']
                                            ?? $room['room_name']
                                            ?? 'Unnamed Room'
                                        ) ?>

                                    </div>

                                </td>



                                <!-- DESCRIPTION -->

                                <td>

                                    <div class="room-description">

                                        <?= htmlspecialchars(
                                            $room['description']
                                            ?? 'No description available.'
                                        ) ?>

                                    </div>

                                </td>



                                <!-- PRICE -->

                                <td>

                                    <span class="price">

                                        <?= number_format(
                                            (float)($room['price'] ?? 0)
                                        ) ?>

                                        RWF

                                    </span>

                                </td>



                                <!-- AVAILABILITY -->

                                <td>

                                    <?php
                                    $availability =
                                        $room['availability']
                                        ?? $room['status']
                                        ?? 1;

                                    $isAvailable =
                                        ($availability == 1 ||
                                         strtolower((string)$availability) === 'available' ||
                                         strtolower((string)$availability) === 'active');
                                    ?>


                                    <?php if ($isAvailable): ?>

                                        <span class="status available">

                                            Available

                                        </span>

                                    <?php else: ?>

                                        <span class="status unavailable">

                                            Unavailable

                                        </span>

                                    <?php endif; ?>

                                </td>



                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit.php?id=<?= (int)$room['id'] ?>"
                                            class="action"
                                            title="Edit Room">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        <a
                                            href="delete.php?id=<?= (int)$room['id'] ?>"
                                            class="action delete"
                                            title="Delete Room"
                                            onclick="return confirm('Are you sure you want to delete this room?');">

                                            <i class="fa-solid fa-trash"></i>

                                        </a>

                                    </div>

                                </td>


                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>


            <?php else: ?>


                <!-- EMPTY STATE -->

                <div class="empty">

                    <div class="empty-icon">

                        <i class="fa-solid fa-bed"></i>

                    </div>

                    <h3>
                        No Rooms Yet
                    </h3>

                    <p>
                        Start by adding your first guest house room.
                    </p>

                    <a
                        href="add.php"
                        class="add-button">

                        <i class="fa-solid fa-plus"></i>

                        Add First Room

                    </a>

                </div>


            <?php endif; ?>


        </div>


    </main>

</div>


</body>

</html>
```
