<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


/* =========================
   CHECK EVENT ID
========================= */

if (!isset($_GET['id'])) {
    header("Location: manage_events.php");
    exit();
}

$id = intval($_GET['id']);


/* =========================
   GET EVENT
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM events WHERE id = $id"
);


if (mysqli_num_rows($result) == 0) {
    header("Location: manage_events.php");
    exit();
}


$event = mysqli_fetch_assoc($result);

$message = "";


/* =========================
   UPDATE EVENT
========================= */

if (isset($_POST['update_event'])) {

    $event_name = mysqli_real_escape_string(
        $conn,
        $_POST['event_name']
    );

    $event_date = mysqli_real_escape_string(
        $conn,
        $_POST['event_date']
    );

    $event_time = mysqli_real_escape_string(
        $conn,
        $_POST['event_time']
    );

    $location = mysqli_real_escape_string(
        $conn,
        $_POST['location']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );


    $sql = "UPDATE events SET

            event_name = '$event_name',

            event_date = '$event_date',

            event_time = '$event_time',

            location = '$location',

            description = '$description'

            WHERE id = $id";


    if (mysqli_query($conn, $sql)) {

        header("Location: manage_events.php");

        exit();

    } else {

        $message =
            "Update failed: " .
            mysqli_error($conn);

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

    <title>Edit Event | Smart Mall</title>

    <link rel="stylesheet" href="style.css">


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            background: #f5f5f5;

            font-family: Arial, sans-serif;

            color: #222;

        }


        /* =========================
           HEADER
        ========================= */

        .event-header {

            height: 75px;

            padding: 0 6%;

            background: #0b0b0b;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.15);

        }


        .event-logo {

            color: white;

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }


        .event-logo span {

            color: #d4af37;

        }


        .dashboard-btn {

            background: #d4af37;

            color: #111;

            padding: 11px 20px;

            border-radius: 5px;

            font-size: 14px;

            font-weight: bold;

            text-decoration: none;

            transition: 0.3s;

        }


        .dashboard-btn:hover {

            background: #f0cf62;

            transform: translateY(-2px);

        }


        /* =========================
           CONTAINER
        ========================= */

        .form-container {

            width: 90%;

            max-width: 850px;

            margin: 50px auto 80px;

        }


        /* =========================
           TITLE
        ========================= */

        .page-title {

            margin-bottom: 25px;

        }


        .page-title h1 {

            margin: 0 0 7px;

            font-size: 38px;

        }


        .page-title p {

            margin: 0;

            color: #777;

            font-size: 14px;

        }


        /* =========================
           FORM BOX
        ========================= */

        .form-box {

            background: white;

            padding: 45px;

            border-radius: 12px;

            border: 1px solid #e8e8e8;

            box-shadow:
                0 12px 40px rgba(0,0,0,0.07);

        }


        /* =========================
           FORM HEADING
        ========================= */

        .form-heading {

            display: flex;

            align-items: center;

            gap: 15px;

            padding-bottom: 25px;

            margin-bottom: 30px;

            border-bottom: 1px solid #eee;

        }


        .form-icon {

            width: 55px;

            height: 55px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #f8f2df;

            border-radius: 10px;

            font-size: 26px;

        }


        .form-heading h2 {

            margin: 0 0 3px;

            font-size: 21px;

        }


        .form-heading p {

            margin: 0;

            color: #888;

            font-size: 13px;

        }


        /* =========================
           FORM GRID
        ========================= */

        .form-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 22px;

        }


        .form-group {

            margin-bottom: 2px;

        }


        .full-width {

            grid-column: 1 / -1;

        }


        /* =========================
           LABEL
        ========================= */

        .form-group label {

            display: block;

            margin-bottom: 8px;

            font-size: 13px;

            font-weight: bold;

            color: #333;

        }


        .required {

            color: #c00000;

        }


        /* =========================
           INPUT
        ========================= */

        .form-group input,
        .form-group textarea {

            width: 100%;

            padding: 14px 15px;

            border: 1px solid #ddd;

            border-radius: 6px;

            background: #fafafa;

            font-family: inherit;

            font-size: 14px;

            outline: none;

            transition: 0.25s;

        }


        .form-group textarea {

            min-height: 130px;

            resize: vertical;

        }


        .form-group input:focus,
        .form-group textarea:focus {

            background: white;

            border-color: #d4af37;

            box-shadow:
                0 0 0 3px
                rgba(212,175,55,0.12);

        }


        /* =========================
           ERROR
        ========================= */

        .error {

            padding: 14px 16px;

            margin-bottom: 25px;

            background: #fff0f0;

            color: #c00000;

            border-left: 4px solid #d00000;

            border-radius: 5px;

            font-size: 14px;

        }


        /* =========================
           BUTTON AREA
        ========================= */

        .button-area {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #eee;

        }


        /* =========================
           UPDATE BUTTON
        ========================= */

        .update-btn {

            border: none;

            background: #111;

            color: white;

            padding: 14px 28px;

            border-radius: 5px;

            font-weight: bold;

            cursor: pointer;

            font-size: 14px;

            transition: 0.3s;

        }


        .update-btn:hover {

            background: #d4af37;

            color: #111;

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px
                rgba(212,175,55,0.25);

        }


        /* =========================
           BACK BUTTON
        ========================= */

        .back-btn {

            color: #777;

            font-size: 14px;

            font-weight: bold;

            text-decoration: none;

            transition: 0.3s;

        }


        .back-btn:hover {

            color: #b18a32;

        }


        /* =========================
           FOOTER
        ========================= */

        .admin-footer {

            padding: 25px;

            background: #0b0b0b;

            color: #777;

            text-align: center;

            font-size: 13px;

        }


        .admin-footer span {

            color: #d4af37;

        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 650px) {

            .event-header {

                height: auto;

                padding: 18px 5%;

                flex-direction: column;

                gap: 15px;

            }


            .form-container {

                width: 92%;

                margin-top: 35px;

            }


            .page-title h1 {

                font-size: 31px;

            }


            .form-box {

                padding: 25px 20px;

            }


            .form-grid {

                grid-template-columns: 1fr;

            }


            .full-width {

                grid-column: auto;

            }


            .button-area {

                flex-direction: column-reverse;

                align-items: stretch;

            }


            .update-btn {

                width: 100%;

            }


            .back-btn {

                text-align: center;

            }

        }

    </style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="event-header">

    <div class="event-logo">

        SMART<span>MALL</span>

        <small
            style="
                color:#888;
                font-size:11px;
                margin-left:8px;
            "
        >
            ADMIN PANEL
        </small>

    </div>


    <a
        href="admin_dashboard.php"
        class="dashboard-btn"
    >
        ← Dashboard
    </a>

</header>



<!-- =========================
     MAIN
========================= -->

<main class="form-container">


    <div class="page-title">

        <h1>
            Edit Event
        </h1>

        <p>
            Update the information of your mall event.
        </p>

    </div>



    <div class="form-box">


        <!-- FORM HEADING -->

        <div class="form-heading">

            <div class="form-icon">
                ✏️
            </div>

            <div>

                <h2>
                    Update Event Information
                </h2>

                <p>
                    Modify the event details and save your changes.
                </p>

            </div>

        </div>



        <!-- ERROR -->

        <?php if ($message != "") { ?>

            <div class="error">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php } ?>



        <form method="POST">


            <div class="form-grid">


                <!-- EVENT NAME -->

                <div class="form-group full-width">

                    <label>

                        Event Name

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        name="event_name"
                        value="<?php
                            echo htmlspecialchars(
                                $event['event_name']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- DATE -->

                <div class="form-group">

                    <label>

                        Event Date

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="date"
                        name="event_date"
                        value="<?php
                            echo htmlspecialchars(
                                $event['event_date']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- TIME -->

                <div class="form-group">

                    <label>

                        Event Time

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="time"
                        name="event_time"
                        value="<?php
                            echo htmlspecialchars(
                                $event['event_time']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- LOCATION -->

                <div class="form-group full-width">

                    <label>

                        Location

                        <span class="required">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        name="location"
                        value="<?php
                            echo htmlspecialchars(
                                $event['location']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- DESCRIPTION -->

                <div class="form-group full-width">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                    ><?php
                        echo htmlspecialchars(
                            $event['description']
                        );
                    ?></textarea>

                </div>


            </div>



            <!-- BUTTONS -->

            <div class="button-area">


                <a
                    href="manage_events.php"
                    class="back-btn"
                >
                    ← Back to Events
                </a>


                <button
                    type="submit"
                    name="update_event"
                    class="update-btn"
                >
                    ✓ Update Event
                </button>


            </div>


        </form>


    </div>


</main>



<!-- =========================
     FOOTER
========================= -->

<footer class="admin-footer">

    Smart Mall Admin Panel © 2026

    <br>

    <span>
        Event Management System
    </span>

</footer>


</body>

</html>