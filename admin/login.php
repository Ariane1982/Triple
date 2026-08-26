```php
<?php

session_start();

require_once "../includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $error = "Please enter username and password.";

    } else {

        $sql = "
            SELECT id, username, email, password, role
            FROM users
            WHERE username = ? OR email = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            die("Database error: " . $conn->error);
        }

        $stmt->bind_param("ss", $username, $username);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {

                $_SESSION["admin_id"] = $user["id"];
                $_SESSION["admin_username"] = $user["username"];
                $_SESSION["admin_role"] = $user["role"];

                header("Location: dashboard.php");
                exit;

            } else {

                $error = "Incorrect username or password.";

            }

        } else {

            $error = "Incorrect username or password.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Triple Guest House</title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: "Poppins", sans-serif;
            background:
                linear-gradient(
                    rgba(8,40,27,.88),
                    rgba(8,40,27,.88)
                ),
                url("../images/a.webp")
                center/cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .login-card {
            background: #fff;
            padding: 45px 40px;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo img {
            width: 170px;
            max-height: 70px;
            object-fit: contain;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading small {
            display: block;
            color: #2f8055;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .heading h1 {
            font-family: "Playfair Display", serif;
            color: #123c2a;
            font-size: 34px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #7b8981;
            font-size: 11px;
        }

        .error {
            background: #fff1f1;
            border-left: 4px solid #c0392b;
            color: #a93226;
            padding: 12px 14px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #405349;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-box {
            position: relative;
        }

        .input-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #789084;
            font-size: 13px;
        }

        .input-box input {
            width: 100%;
            padding: 14px 15px 14px 42px;
            border: 1px solid #dce6df;
            background: #fbfdfb;
            outline: none;
            font-family: "Poppins", sans-serif;
            font-size: 12px;
            color: #26372e;
            transition: .3s;
        }

        .input-box input:focus {
            border-color: #2f8055;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(47,128,85,.08);
        }

        .login-button {
            width: 100%;
            border: none;
            background: #123c2a;
            color: #fff;
            padding: 16px;
            font-family: "Poppins", sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: .3s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #2f8055;
        }

        .login-button i {
            margin-left: 8px;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #6f7d75;
            font-size: 10px;
        }

        .back-home:hover {
            color: #2f8055;
        }

        .footer-note {
            text-align: center;
            color: rgba(255,255,255,.7);
            font-size: 9px;
            margin-top: 20px;
        }

        @media(max-width: 500px) {

            .login-card {
                padding: 35px 25px;
            }

            .heading h1 {
                font-size: 30px;
            }

        }

    </style>

</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="logo">

            <img
                src="../images/logo.jpeg"
                alt="Triple Guest House Logo"
            >

        </div>

        <div class="heading">

            <small>
                TRIPLE GUEST HOUSE
            </small>

            <h1>
                Admin Login
            </h1>

            <p>
                Sign in to manage your guest house.
            </p>

        </div>

        <?php if ($error !== ""): ?>

            <div class="error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">

                <label>
                    Username or Email
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Enter username or email"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <div class="form-group">

                <label>
                    Password
                </label>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="current-password"
                        required
                    >

                </div>

            </div>

            <button
                type="submit"
                class="login-button">

                Login to Dashboard

                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>

        <a href="../index.php" class="back-home">

            <i class="fa-solid fa-arrow-left"></i>

            Back to Website

        </a>

    </div>

    <div class="footer-note">

        © <?= date("Y") ?> Triple Guest House.
        Admin Portal.

    </div>

</div>

</body>

</html>
```
