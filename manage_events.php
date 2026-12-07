<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


/* =========================
   DELETE EVENT
========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM events WHERE id=$id"
    );

    header("Location: manage_events.php");
    exit();
}


/* =========================
   GET EVENTS
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM events ORDER BY event_date ASC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Manage Events | Smart Mall</title>

    <link rel="stylesheet" href="style.css">


    <style>

        /* =========================
           GLOBAL
        ========================= */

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

        .event-admin-header {

            height: 75px;

            padding: 0 6%;

            background: #0b0b0b;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.15);

        }


        .event-admin-logo {

            color: white;

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }


        .event-admin-logo span {

            color: #d4af37;

        }


        .dashboard-btn {

            background: #d4af37;

            color: #111;

            padding: 11px 20px;

            border-radius: 4px;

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

        .manage-container {

            width: 90%;

            max-width: 1250px;

            margin: 50px auto;

        }


        /* =========================
           PAGE HEADER
        ========================= */

        .manage-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 30px;

        }


        .title-area h1 {

            margin: 0 0 7px;

            font-size: 38px;

        }


        .title-area p {

            margin: 0;

            color: #777;

            font-size: 14px;

        }


        /* =========================
           ADD BUTTON
        ========================= */

        .add-btn {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #111;

            color: white;

            padding: 13px 22px;

            border-radius: 5px;

            font-weight: bold;

            text-decoration: none;

            transition: 0.3s;

        }


        .add-btn:hover {

            background: #d4af37;

            color: #111;

            transform: translateY(-2px);

        }


        /* =========================
           TABLE BOX
        ========================= */

        .table-box {

            background: white;

            border-radius: 12px;

            overflow: hidden;

            border: 1px solid #e9e9e9;

            box-shadow:
                0 10px 35px rgba(0,0,0,0.06);

        }


        /* =========================
           TABLE TOP
        ========================= */

        .table-top {

            padding: 22px 25px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border-bottom: 1px solid #eee;

        }


        .table-top h2 {

            margin: 0;

            font-size: 20px;

        }


        .event-count {

            color: #b18a32;

            font-weight: bold;

            font-size: 14px;

        }


        /* =========================
           TABLE
        ========================= */

        .table-scroll {

            overflow-x: auto;

        }


        table {

            width: 100%;

            min-width: 850px;

            border-collapse: collapse;

        }


        th {

            background: #111;

            color: white;

            padding: 16px 18px;

            text-align: left;

            font-size: 12px;

            letter-spacing: 1px;

        }


        th:first-child {

            color: #d4af37;

        }


        td {

            padding: 18px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

        }


        tbody tr {

            transition: 0.25s;

        }


        tbody tr:hover {

            background: #fffaf0;

        }


        /* =========================
           ID
        ========================= */

        .event-id {

            color: #999;

            font-weight: bold;

        }


        /* =========================
           EVENT NAME
        ========================= */

        .event-name {

            font-weight: bold;

            color: #222;

        }


        /* =========================
           DATE
        ========================= */

        .event-date {

            color: #9b751b;

            font-weight: bold;

        }


        /* =========================
           TIME
        ========================= */

        .event-time {

            color: #555;

            font-weight: 500;

        }


        /* =========================
           LOCATION
        ========================= */

        .event-location {

            color: #666;

        }


        /* =========================
           ACTIONS
        ========================= */

        .actions {

            display: flex;

            gap: 8px;

        }


        .edit-btn,
        .delete-btn {

            display: inline-block;

            padding: 8px 13px;

            border-radius: 4px;

            font-size: 12px;

            font-weight: bold;

            text-decoration: none;

            transition: 0.25s;

        }


        .edit-btn {

            background: #eef5ff;

            color: #1769aa;

        }


        .edit-btn:hover {

            background: #1769aa;

            color: white;

        }


        .delete-btn {

            background: #fff0f0;

            color: #d00000;

        }


        .delete-btn:hover {

            background: #d00000;

            color: white;

        }


        /* =========================
           EMPTY
        ========================= */

        .empty {

            text-align: center;

            padding: 60px 20px;

            color: #777;

        }


        .empty-icon {

            font-size: 45px;

            margin-bottom: 10px;

        }


        /* =========================
           FOOTER
        ========================= */

        .admin-footer {

            margin-top: 80px;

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
           TABLET
        ========================= */

        @media (max-width: 750px) {

            .manage-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 20px;

            }


            .title-area h1 {

                font-size: 32px;

            }

        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 500px) {

            .event-admin-header {

                height: auto;

                padding: 18px 5%;

                flex-direction: column;

                gap: 15px;

            }


            .manage-container {

                width: 92%;

                margin: 35px auto;

            }


            .add-btn {

                width: 100%;

                justify-content: center;

            }


            .table-top {

                padding: 18px;

            }

        }

    </style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="event-admin-header">

    <div class="event-admin-logo">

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

<main class="manage-container">


    <!-- PAGE HEADER -->

    <div class="manage-header">

        <div class="title-area">

            <h1>
                Manage Events
            </h1>

            <p>
                Create and manage all Smart Mall events.
            </p>

        </div>


        <a
            href="add_event.php"
            class="add-btn"
        >
            ＋ Add New Event
        </a>

    </div>



    <!-- =========================
         TABLE
    ========================= -->

    <div class="table-box">


        <div class="table-top">

            <h2>
                🎉 Event Directory
            </h2>


            <span class="event-count">

                <?php echo mysqli_num_rows($result); ?>

                Events

            </span>

        </div>


        <div class="table-scroll">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>EVENT NAME</th>

                        <th>DATE</th>

                        <th>TIME</th>

                        <th>LOCATION</th>

                        <th>ACTION</th>

                    </tr>

                </thead>


                <tbody>


                <?php if (mysqli_num_rows($result) > 0) { ?>


                    <?php while ($event = mysqli_fetch_assoc($result)) { ?>


                        <tr>


                            <td>

                                <span class="event-id">

                                    #<?php
                                    echo $event['id'];
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="event-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $event['event_name']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="event-date">

                                    <?php
                                    echo htmlspecialchars(
                                        $event['event_date']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="event-time">

                                    <?php
                                    echo htmlspecialchars(
                                        $event['event_time']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="event-location">

                                    📍

                                    <?php
                                    echo htmlspecialchars(
                                        $event['location']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <div class="actions">


                                    <a
                                        href="edit_event.php?id=<?php echo $event['id']; ?>"
                                        class="edit-btn"
                                    >
                                        ✏ Edit
                                    </a>


                                    <a
                                        href="manage_events.php?delete=<?php echo $event['id']; ?>"
                                        class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this event?');"
                                    >
                                        🗑 Delete
                                    </a>


                                </div>

                            </td>


                        </tr>


                    <?php } ?>


                <?php } else { ?>


                    <tr>

                        <td
                            colspan="6"
                            class="empty"
                        >

                            <div class="empty-icon">
                                🎉
                            </div>

                            <strong>
                                No Events Found
                            </strong>

                            <br>

                            <small>
                                Click "Add New Event" to create your first event.
                            </small>

                        </td>

                    </tr>


                <?php } ?>


                </tbody>

            </table>

        </div>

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