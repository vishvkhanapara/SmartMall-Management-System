<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


/* DELETE MESSAGE */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM contact_messages WHERE id=$id"
    );

    header("Location: messages.php");
    exit();
}


/* GET MESSAGES */

$result = mysqli_query(
    $conn,
    "SELECT * FROM contact_messages ORDER BY id DESC"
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

    <title>Contact Messages | Smart Mall</title>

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


        /* HEADER */

        .admin-top {

            background: #0b0b0b;

            color: white;

            padding: 18px 6%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow:
                0 5px 20px
                rgba(0,0,0,0.15);

        }


        .logo {

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }


        .logo span {

            color: #d4af37;

        }


        .dashboard-btn {

            background: #d4af37;

            color: #111;

            padding: 10px 18px;

            border-radius: 5px;

            text-decoration: none;

            font-weight: bold;

            font-size: 14px;

            transition: 0.3s;

        }


        .dashboard-btn:hover {

            background: #f0cf62;

            transform: translateY(-2px);

        }


        /* CONTAINER */

        .container {

            width: 92%;

            max-width: 1400px;

            margin: 40px auto 70px;

        }


        /* PAGE HEADER */

        .page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

        }


        .page-header h1 {

            margin: 0;

            font-size: 35px;

        }


        .page-header p {

            color: #777;

            margin-top: 7px;

            font-size: 14px;

        }


        .message-count {

            background: #111;

            color: white;

            padding: 12px 18px;

            border-radius: 7px;

            font-weight: bold;

        }


        .message-count span {

            color: #d4af37;

            font-size: 20px;

        }


        /* TABLE BOX */

        .table-box {

            background: white;

            border-radius: 10px;

            overflow: hidden;

            border: 1px solid #e5e5e5;

            box-shadow:
                0 10px 30px
                rgba(0,0,0,0.07);

        }


        .table-scroll {

            overflow-x: auto;

        }


        table {

            width: 100%;

            min-width: 1050px;

            border-collapse: collapse;

        }


        th {

            background: #111;

            color: white;

            padding: 16px 14px;

            text-align: left;

            font-size: 13px;

            text-transform: uppercase;

            letter-spacing: 0.5px;

        }


        th:first-child {

            color: #d4af37;

        }


        td {

            padding: 16px 14px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

            vertical-align: top;

        }


        tbody tr {

            transition: 0.2s;

        }


        tbody tr:hover {

            background: #fffaf0;

        }


        tbody tr:last-child td {

            border-bottom: none;

        }


        /* ID */

        .message-id {

            font-weight: bold;

            color: #d4af37;

        }


        /* NAME */

        .name {

            font-weight: bold;

            color: #222;

        }


        /* EMAIL */

        .email {

            color: #1769aa;

            word-break: break-word;

        }


        /* PHONE */

        .phone {

            color: #555;

            white-space: nowrap;

        }


        /* SUBJECT */

        .subject {

            font-weight: bold;

        }


        /* MESSAGE */

        .message {

            max-width: 300px;

            line-height: 1.5;

            color: #666;

        }


        /* DATE */

        .date {

            color: #777;

            white-space: nowrap;

            font-size: 13px;

        }


        /* DELETE */

        .delete-btn {

            display: inline-block;

            background: #fff0f0;

            color: #c00000;

            padding: 8px 12px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

            transition: 0.3s;

            white-space: nowrap;

        }


        .delete-btn:hover {

            background: #c00000;

            color: white;

        }


        /* EMPTY */

        .empty {

            text-align: center;

            padding: 60px 20px;

            color: #777;

        }


        .empty-icon {

            font-size: 45px;

            margin-bottom: 15px;

        }


        .empty h3 {

            margin: 0 0 8px;

            color: #333;

        }


        .empty p {

            margin: 0;

        }


        /* FOOTER */

        .footer {

            background: #0b0b0b;

            color: #777;

            text-align: center;

            padding: 25px;

            font-size: 13px;

        }


        .footer span {

            color: #d4af37;

        }


        /* MOBILE */

        @media (max-width: 650px) {

            .admin-top {

                padding: 16px 5%;

            }


            .logo {

                font-size: 18px;

            }


            .container {

                width: 94%;

                margin-top: 30px;

            }


            .page-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }


            .page-header h1 {

                font-size: 28px;

            }


            .message-count {

                width: 100%;

            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<header class="admin-top">

    <div class="logo">

        SMART<span>MALL</span>

        <small
            style="
                color:#888;
                font-size:10px;
                margin-left:7px;
            "
        >
            ADMIN
        </small>

    </div>


    <a
        href="admin_dashboard.php"
        class="dashboard-btn"
    >

        ← Dashboard

    </a>

</header>



<!-- MAIN -->

<main class="container">


    <div class="page-header">

        <div>

            <h1>Contact Messages</h1>

            <p>
                Manage messages received from Smart Mall visitors.
            </p>

        </div>


        <?php

        $message_count = mysqli_num_rows($result);

        ?>

        <div class="message-count">

            Total Messages:

            <span>
                <?php echo $message_count; ?>
            </span>

        </div>

    </div>



    <!-- TABLE -->

    <div class="table-box">

        <div class="table-scroll">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Subject</th>

                        <th>Message</th>

                        <th>Date</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>


                <?php if ($message_count > 0) { ?>


                    <?php while (
                        $row = mysqli_fetch_assoc($result)
                    ) { ?>


                        <tr>


                            <td>

                                <span class="message-id">

                                    #<?php
                                    echo $row['id'];
                                    ?>

                                </span>

                            </td>


                            <td>

                                <div class="name">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['name']
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <div class="email">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['email']
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <div class="phone">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['phone']
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <div class="subject">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['subject']
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <div class="message">

                                    <?php
                                    echo nl2br(
                                        htmlspecialchars(
                                            $row['message']
                                        )
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <div class="date">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['created_at']
                                    );
                                    ?>

                                </div>

                            </td>


                            <td>

                                <a
                                    href="messages.php?delete=<?php
                                        echo $row['id'];
                                    ?>"
                                    class="delete-btn"

                                    onclick="
                                        return confirm(
                                            'Are you sure you want to delete this message?'
                                        );
                                    "
                                >

                                    🗑 Delete

                                </a>

                            </td>


                        </tr>


                    <?php } ?>


                <?php } else { ?>


                    <tr>

                        <td
                            colspan="8"
                            class="empty"
                        >

                            <div class="empty-icon">
                                ✉
                            </div>

                            <h3>
                                No Messages Found
                            </h3>

                            <p>
                                Contact messages will appear here.
                            </p>

                        </td>

                    </tr>


                <?php } ?>


                </tbody>

            </table>

        </div>

    </div>


</main>



<footer class="footer">

    Smart Mall Admin Panel © 2026

    <br>

    <span>
        Contact Message Management
    </span>

</footer>


</body>

</html>