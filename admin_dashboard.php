<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include "dp.php";

/* =========================
   DASHBOARD COUNTS
   ========================= */

$shops_result = mysqli_query($conn, "SELECT id FROM shops");
$shop_count = mysqli_num_rows($shops_result);

$events_result = mysqli_query($conn, "SELECT id FROM events");
$event_count = mysqli_num_rows($events_result);

$offers_result = mysqli_query($conn, "SELECT id FROM offers");
$offer_count = mysqli_num_rows($offers_result);

$messages_result = mysqli_query($conn, "SELECT id FROM contact_messages");
$message_count = mysqli_num_rows($messages_result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Smart Mall</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================================
           SMART MALL ADMIN DASHBOARD
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        a {
            text-decoration: none;
        }


        /* =========================================
           HEADER
        ========================================= */

        .admin-header {
            height: 75px;

            background: #0b0b0b;

            padding: 0 6%;

            display: flex;
            align-items: center;
            justify-content: space-between;

            border-bottom: 1px solid #2d2d2d;

            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .admin-logo {
            color: white;

            font-size: 23px;
            font-weight: bold;

            letter-spacing: 2px;
        }

        .admin-logo span {
            color: #d4af37;
        }

        .admin-badge {
            color: #aaa;

            font-size: 12px;

            margin-left: 8px;

            letter-spacing: 1px;
        }

        .logout {
            background: #d4af37;

            color: #111;

            padding: 10px 20px;

            border-radius: 4px;

            font-size: 14px;

            font-weight: bold;

            transition: 0.3s;
        }

        .logout:hover {
            background: #f0cf62;

            transform: translateY(-2px);
        }


        /* =========================================
           DASHBOARD
        ========================================= */

        .dashboard {
            width: 90%;

            max-width: 1250px;

            margin: 50px auto;
        }

        .dashboard-title {
            margin-bottom: 35px;
        }

        .dashboard-title h1 {
            font-size: 40px;

            margin-bottom: 8px;
        }

        .dashboard-title p {
            color: #777;

            font-size: 15px;
        }

        .dashboard-title span {
            color: #b18a32;

            font-weight: bold;
        }


        /* =========================================
           STATISTICS
        ========================================= */

        .dashboard-cards {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 22px;

            margin-bottom: 45px;
        }

        .dashboard-card {
            position: relative;

            background: white;

            padding: 28px;

            min-height: 190px;

            border-radius: 10px;

            border: 1px solid #eeeeee;

            overflow: hidden;

            transition: 0.3s;

            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .dashboard-card::before {
            content: "";

            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 4px;

            background: #d4af37;
        }

        .dashboard-card:hover {
            transform: translateY(-7px);

            box-shadow:
                0 18px 40px rgba(0,0,0,0.10);
        }

        .card-icon {
            width: 50px;
            height: 50px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #f8f2df;

            border-radius: 10px;

            font-size: 24px;

            margin-bottom: 18px;
        }

        .dashboard-card h3 {
            color: #777;

            font-size: 12px;

            letter-spacing: 2px;

            margin-bottom: 5px;
        }

        .dashboard-card h2 {
            font-size: 38px;

            margin-bottom: 12px;
        }

        .dashboard-card a {
            color: #b18a32;

            font-size: 13px;

            font-weight: bold;

            transition: 0.3s;
        }

        .dashboard-card a:hover {
            color: #111;
        }


        /* =========================================
           QUICK ACTIONS
        ========================================= */

        .quick-title {
            margin-bottom: 20px;
        }

        .quick-title h2 {
            font-size: 25px;
        }

        .quick-actions {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }

        .quick-action {
            background: #111;

            color: white;

            padding: 25px;

            border-radius: 9px;

            transition: 0.3s;

            border: 1px solid #222;
        }

        .quick-action:hover {
            transform: translateY(-5px);

            background: #1d1d1d;

            border-color: #d4af37;
        }

        .quick-action .icon {
            font-size: 28px;

            margin-bottom: 12px;
        }

        .quick-action h3 {
            color: #d4af37;

            margin-bottom: 6px;

            font-size: 17px;
        }

        .quick-action p {
            color: #aaa;

            font-size: 13px;
        }


        /* =========================================
           FOOTER
        ========================================= */

        .admin-footer {
            margin-top: 70px;

            padding: 25px;

            text-align: center;

            background: #0b0b0b;

            color: #777;

            font-size: 13px;
        }

        .admin-footer span {
            color: #d4af37;
        }


        /* =========================================
           TABLET
        ========================================= */

        @media (max-width: 1000px) {

            .dashboard-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 600px) {

            .admin-header {
                height: auto;

                padding: 18px 5%;

                gap: 15px;

                flex-direction: column;
            }

            .admin-logo {
                font-size: 19px;
            }

            .dashboard {
                width: 90%;

                margin: 35px auto;
            }

            .dashboard-title h1 {
                font-size: 32px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<!-- =========================================
     HEADER
========================================= -->

<header class="admin-header">

    <div class="admin-logo">

        SMART<span>MALL</span>

        <small class="admin-badge">
            ADMIN PANEL
        </small>

    </div>

    <a href="logout.php" class="logout">
        Logout
    </a>

</header>


<!-- =========================================
     MAIN DASHBOARD
========================================= -->

<main class="dashboard">


    <!-- TITLE -->

    <div class="dashboard-title">

        <h1>
            Dashboard
        </h1>

        <p>
            Welcome back,
            <span>
                <?php echo htmlspecialchars($_SESSION['admin']); ?>
            </span>
            👋
        </p>

    </div>


    <!-- =====================================
         STATISTICS CARDS
    ====================================== -->

    <div class="dashboard-cards">


        <!-- SHOPS -->

        <div class="dashboard-card">

            <div class="card-icon">
                🏬
            </div>

            <h3>
                SHOPS
            </h3>

            <h2>
                <?php echo $shop_count; ?>
            </h2>

            <a href="manage_shops.php">
                Manage Shops →
            </a>

        </div>


        <!-- EVENTS -->

        <div class="dashboard-card">

            <div class="card-icon">
                🎉
            </div>

            <h3>
                EVENTS
            </h3>

            <h2>
                <?php echo $event_count; ?>
            </h2>

            <a href="manage_events.php">
                Manage Events →
            </a>

        </div>


        <!-- OFFERS -->

        <div class="dashboard-card">

            <div class="card-icon">
                🏷️
            </div>

            <h3>
                OFFERS
            </h3>

            <h2>
                <?php echo $offer_count; ?>
            </h2>

            <a href="manage_offers.php">
                Manage Offers →
            </a>

        </div>


        <!-- MESSAGES -->

        <div class="dashboard-card">

            <div class="card-icon">
                📩
            </div>

            <h3>
                MESSAGES
            </h3>

            <h2>
                <?php echo $message_count; ?>
            </h2>

            <a href="messages.php">
                View Messages →
            </a>

        </div>


    </div>


    <!-- =====================================
         QUICK ACTIONS
    ====================================== -->

    <div class="quick-title">

        <h2>
            Quick Management
        </h2>

    </div>


    <div class="quick-actions">


        <a href="manage_shops.php" class="quick-action">

            <div class="icon">
                🏬
            </div>

            <h3>
                Manage Shops
            </h3>

            <p>
                Add, edit or delete mall shops.
            </p>

        </a>


        <a href="manage_events.php" class="quick-action">

            <div class="icon">
                🎉
            </div>

            <h3>
                Manage Events
            </h3>

            <p>
                Manage upcoming mall events.
            </p>

        </a>


        <a href="manage_offers.php" class="quick-action">

            <div class="icon">
                🏷️
            </div>

            <h3>
                Manage Offers
            </h3>

            <p>
                Add and manage special offers.
            </p>

        </a>


        <a href="messages.php" class="quick-action">

            <div class="icon">
                📩
            </div>

            <h3>
                Contact Messages
            </h3>

            <p>
                View visitor messages.
            </p>

        </a>


    </div>


</main>


<!-- =========================================
     FOOTER
========================================= -->

<footer class="admin-footer">

    Smart Mall Admin Panel © 2026

    <br>

    <span>
        Management System
    </span>

</footer>


</body>

</html>