<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


/* =========================
   DELETE OFFER
========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM offers WHERE id=$id"
    );

    header("Location: manage_offers.php");
    exit();
}


/* =========================
   GET OFFERS
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM offers ORDER BY id DESC"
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

    <title>Manage Offers | Smart Mall</title>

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

        .admin-top {

            background: #0b0b0b;

            color: white;

            padding: 18px 6%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow:
                0 5px 20px rgba(0,0,0,0.15);

        }


        .admin-logo {

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }


        .admin-logo span {

            color: #d4af37;

        }


        .admin-top a {

            background: #d4af37;

            color: #111;

            padding: 11px 20px;

            border-radius: 5px;

            text-decoration: none;

            font-weight: bold;

            font-size: 14px;

            transition: 0.3s;

        }


        .admin-top a:hover {

            background: #f0cf62;

            transform: translateY(-2px);

        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 90%;

            max-width: 1250px;

            margin: 45px auto 80px;

        }


        /* =========================
           PAGE HEADER
        ========================= */

        .page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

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
           ADD BUTTON
        ========================= */

        .add-btn {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #111;

            color: white;

            padding: 13px 20px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition: 0.3s;

        }


        .add-btn:hover {

            background: #d4af37;

            color: #111;

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px
                rgba(212,175,55,0.25);

        }


        /* =========================
           TABLE BOX
        ========================= */

        .table-box {

            background: white;

            border-radius: 12px;

            overflow: hidden;

            border: 1px solid #e7e7e7;

            box-shadow:
                0 12px 35px
                rgba(0,0,0,0.07);

        }


        .table-title {

            padding: 22px 25px;

            border-bottom: 1px solid #eee;

            display: flex;

            align-items: center;

            gap: 12px;

        }


        .offer-icon {

            width: 42px;

            height: 42px;

            background: #f8f2df;

            border-radius: 8px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 20px;

        }


        .table-title h2 {

            margin: 0;

            font-size: 19px;

        }


        .table-title p {

            margin: 4px 0 0;

            color: #888;

            font-size: 12px;

        }


        /* =========================
           TABLE
        ========================= */

        .table-wrapper {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 850px;

        }


        th {

            background: #111;

            color: white;

            padding: 16px 18px;

            text-align: left;

            font-size: 12px;

            letter-spacing: 0.5px;

            text-transform: uppercase;

        }


        th:first-child {

            color: #d4af37;

        }


        td {

            padding: 17px 18px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

        }


        tbody tr {

            transition: 0.2s;

        }


        tbody tr:hover {

            background: #fffdf5;

        }


        tbody tr:last-child td {

            border-bottom: none;

        }


        /* =========================
           ID
        ========================= */

        .id-badge {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 32px;

            height: 28px;

            padding: 0 8px;

            background: #f5f5f5;

            border-radius: 5px;

            font-weight: bold;

            color: #555;

            font-size: 12px;

        }


        /* =========================
           OFFER TITLE
        ========================= */

        .offer-title {

            font-weight: bold;

            color: #222;

        }


        /* =========================
           CATEGORY
        ========================= */

        .category-badge {

            display: inline-block;

            padding: 6px 11px;

            background: #f5f1e4;

            color: #8a6a19;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           DISCOUNT
        ========================= */

        .discount-badge {

            display: inline-block;

            padding: 7px 12px;

            background: #111;

            color: #d4af37;

            border-radius: 5px;

            font-weight: bold;

            font-size: 13px;

        }


        /* =========================
           DATE
        ========================= */

        .date-text {

            color: #555;

            font-size: 13px;

        }


        /* =========================
           ACTIONS
        ========================= */

        .actions {

            display: flex;

            align-items: center;

            gap: 8px;

        }


        .edit-btn,
        .delete-btn {

            display: inline-block;

            padding: 7px 12px;

            border-radius: 4px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

            transition: 0.2s;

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

            color: #c00000;

        }


        .delete-btn:hover {

            background: #c00000;

            color: white;

        }


        /* =========================
           EMPTY
        ========================= */

        .empty {

            text-align: center;

            padding: 70px 20px;

            color: #777;

        }


        .empty-icon {

            font-size: 45px;

            margin-bottom: 12px;

        }


        .empty h3 {

            margin: 0 0 7px;

            color: #333;

        }


        .empty p {

            margin: 0;

            font-size: 13px;

        }


        /* =========================
           FOOTER
        ========================= */

        .admin-footer {

            background: #0b0b0b;

            color: #777;

            text-align: center;

            padding: 25px;

            font-size: 13px;

        }


        .admin-footer span {

            color: #d4af37;

        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            .admin-top {

                padding: 17px 5%;

            }


            .admin-logo {

                font-size: 18px;

            }


            .container {

                width: 92%;

                margin-top: 35px;

            }


            .page-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 20px;

            }


            .page-title h1 {

                font-size: 31px;

            }


            .add-btn {

                width: 100%;

                justify-content: center;

            }


            .table-title {

                padding: 18px;

            }

        }

    </style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="admin-top">

    <div class="admin-logo">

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


    <a href="admin_dashboard.php">

        ← Dashboard

    </a>

</header>



<!-- =========================
     MAIN
========================= -->

<main class="container">


    <div class="page-header">


        <div class="page-title">

            <h1>
                Manage Offers
            </h1>

            <p>
                Create and manage special offers for Smart Mall.
            </p>

        </div>


        <a
            href="add_offer.php"
            class="add-btn"
        >

            <span>+</span>

            Add New Offer

        </a>


    </div>



    <!-- TABLE -->

    <div class="table-box">


        <div class="table-title">

            <div class="offer-icon">
                🏷️
            </div>

            <div>

                <h2>
                    All Offers
                </h2>

                <p>
                    View, edit or remove mall offers
                </p>

            </div>

        </div>



        <div class="table-wrapper">

            <table>


                <thead>

                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Offer Title
                        </th>

                        <th>
                            Category
                        </th>

                        <th>
                            Discount
                        </th>

                        <th>
                            Valid Until
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>


                    <?php if (mysqli_num_rows($result) > 0) { ?>


                        <?php while ($offer = mysqli_fetch_assoc($result)) { ?>


                            <tr>


                                <td>

                                    <span class="id-badge">

                                        <?php
                                        echo $offer['id'];
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <div class="offer-title">

                                        <?php
                                        echo htmlspecialchars(
                                            $offer['title']
                                        );
                                        ?>

                                    </div>

                                </td>


                                <td>

                                    <span class="category-badge">

                                        <?php
                                        echo htmlspecialchars(
                                            $offer['category']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="discount-badge">

                                        <?php
                                        echo htmlspecialchars(
                                            $offer['discount']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <span class="date-text">

                                        <?php
                                        echo htmlspecialchars(
                                            $offer['valid_until']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <div class="actions">


                                        <a
                                            href="edit_offer.php?id=<?php echo $offer['id']; ?>"
                                            class="edit-btn"
                                        >
                                            ✏ Edit
                                        </a>


                                        <a
                                            href="manage_offers.php?delete=<?php echo $offer['id']; ?>"
                                            class="delete-btn"
                                            onclick="return confirm('Are you sure you want to delete this offer?');"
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
                                    🏷️
                                </div>

                                <h3>
                                    No Offers Found
                                </h3>

                                <p>
                                    Click "Add New Offer" to create your first offer.
                                </p>

                            </td>

                        </tr>


                    <?php } ?>


                </tbody>


            </table>

        </div>

    </div>


</main>



<footer class="admin-footer">

    Smart Mall Admin Panel © 2026

    <br>

    <span>
        Offer Management System
    </span>

</footer>


</body>

</html>