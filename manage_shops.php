<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


/* =========================
   DELETE SHOP
========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query($conn, "DELETE FROM shops WHERE id=$id");

    header("Location: manage_shops.php");
    exit();
}


/* =========================
   GET SHOPS
========================= */

$result = mysqli_query(
    $conn,
    "SELECT * FROM shops ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Shops | Smart Mall</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================
           PAGE
        ========================= */

        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            color: #222;
        }


        /* =========================
           HEADER
        ========================= */

        .shop-admin-header {

            height: 75px;

            padding: 0 6%;

            background: #0b0b0b;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow: 0 5px 20px rgba(0,0,0,0.15);

        }

        .shop-admin-logo {

            color: white;

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }

        .shop-admin-logo span {

            color: #d4af37;

        }

        .dashboard-btn {

            background: #d4af37;

            color: #111;

            padding: 11px 20px;

            border-radius: 4px;

            font-weight: bold;

            font-size: 14px;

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

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

        }

        .title-area h1 {

            font-size: 38px;

            margin-bottom: 5px;

        }

        .title-area p {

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

            font-size: 20px;

        }

        .shop-count {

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

            border-collapse: collapse;

            min-width: 750px;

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

            border-bottom: 1px solid #eeeeee;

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

        .shop-id {

            color: #999;

            font-weight: bold;

        }


        /* =========================
           SHOP NAME
        ========================= */

        .shop-name {

            font-weight: bold;

            color: #222;

        }


        /* =========================
           CATEGORY
        ========================= */

        .category-badge {

            display: inline-block;

            padding: 6px 11px;

            background: #f7f1df;

            color: #9b751b;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        /* =========================
           FLOOR
        ========================= */

        .floor-text {

            color: #666;

        }


        /* =========================
           SHOP NUMBER
        ========================= */

        .shop-number {

            font-weight: bold;

            color: #333;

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

                align-items: flex-start;

                gap: 20px;

                flex-direction: column;

            }

            .title-area h1 {

                font-size: 32px;

            }

        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 500px) {

            .shop-admin-header {

                height: auto;

                padding: 18px 5%;

                gap: 15px;

                flex-direction: column;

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

<header class="shop-admin-header">

    <div class="shop-admin-logo">

        SMART<span>MALL</span>

        <small style="color:#888; font-size:11px; margin-left:8px;">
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
                Manage Shops
            </h1>

            <p>
                Add, edit and manage all Smart Mall shops.
            </p>

        </div>


        <a
            href="add_shop.php"
            class="add-btn"
        >
            ＋ Add New Shop
        </a>

    </div>



    <!-- =========================
         TABLE
    ========================= -->

    <div class="table-box">


        <div class="table-top">

            <h2>
                🏬 Shop Directory
            </h2>

            <span class="shop-count">

                <?php echo mysqli_num_rows($result); ?>

                Shops

            </span>

        </div>


        <div class="table-scroll">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>SHOP NAME</th>

                        <th>CATEGORY</th>

                        <th>FLOOR</th>

                        <th>SHOP NUMBER</th>

                        <th>ACTION</th>

                    </tr>

                </thead>


                <tbody>


                <?php if (mysqli_num_rows($result) > 0) { ?>


                    <?php while ($shop = mysqli_fetch_assoc($result)) { ?>


                        <tr>


                            <td>

                                <span class="shop-id">

                                    #<?php echo $shop['id']; ?>

                                </span>

                            </td>


                            <td>

                                <span class="shop-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $shop['shop_name']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="category-badge">

                                    <?php
                                    echo htmlspecialchars(
                                        $shop['category']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="floor-text">

                                    <?php
                                    echo htmlspecialchars(
                                        $shop['floor']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <span class="shop-number">

                                    <?php
                                    echo htmlspecialchars(
                                        $shop['shop_number']
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <div class="actions">


                                    <a
                                        href="edit_shop.php?id=<?php echo $shop['id']; ?>"
                                        class="edit-btn"
                                    >
                                        ✏ Edit
                                    </a>


                                    <a
                                        href="manage_shops.php?delete=<?php echo $shop['id']; ?>"
                                        class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this shop?');"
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
                                🏬
                            </div>

                            <strong>
                                No Shops Found
                            </strong>

                            <br>

                            <small>
                                Click "Add New Shop" to create your first shop.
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
        Shop Management System
    </span>

</footer>


</body>

</html>