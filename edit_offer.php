<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";


if (!isset($_GET['id'])) {
    header("Location: manage_offers.php");
    exit();
}

$id = intval($_GET['id']);


/* GET OFFER */

$result = mysqli_query(
    $conn,
    "SELECT * FROM offers WHERE id=$id"
);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_offers.php");
    exit();
}

$offer = mysqli_fetch_assoc($result);

$message = "";


/* UPDATE OFFER */

if (isset($_POST['update_offer'])) {

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $category = mysqli_real_escape_string(
        $conn,
        $_POST['category']
    );

    $discount = mysqli_real_escape_string(
        $conn,
        $_POST['discount']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $valid_until = mysqli_real_escape_string(
        $conn,
        $_POST['valid_until']
    );


    $sql = "UPDATE offers SET

            title='$title',

            category='$category',

            discount='$discount',

            description='$description',

            valid_until='$valid_until'

            WHERE id=$id";


    if (mysqli_query($conn, $sql)) {

        header("Location: manage_offers.php");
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

    <title>Edit Offer | Smart Mall</title>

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

        .form-container {

            width: 90%;

            max-width: 800px;

            margin: 45px auto 70px;

        }


        /* FORM BOX */

        .form-box {

            background: white;

            border-radius: 12px;

            overflow: hidden;

            border: 1px solid #e7e7e7;

            box-shadow:
                0 12px 35px
                rgba(0,0,0,0.08);

        }


        /* HEADER */

        .form-header {

            background: #111;

            color: white;

            padding: 28px 35px;

            border-bottom: 3px solid #d4af37;

        }


        .form-header h1 {

            margin: 0 0 7px;

            font-size: 30px;

        }


        .form-header p {

            margin: 0;

            color: #aaa;

            font-size: 13px;

        }


        .offer-symbol {

            color: #d4af37;

            font-size: 25px;

            margin-right: 8px;

        }


        /* CONTENT */

        .form-content {

            padding: 35px;

        }


        .form-group {

            margin-bottom: 22px;

        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            font-weight: bold;

            font-size: 14px;

            color: #333;

        }


        .required {

            color: #c00;

        }


        .form-group input,

        .form-group select,

        .form-group textarea {

            width: 100%;

            padding: 14px 15px;

            border: 1px solid #ddd;

            border-radius: 6px;

            font-family: inherit;

            font-size: 14px;

            outline: none;

            transition: 0.3s;

            background: white;

        }


        .form-group input:focus,

        .form-group select:focus,

        .form-group textarea:focus {

            border-color: #d4af37;

            box-shadow:
                0 0 0 3px
                rgba(212,175,55,0.12);

        }


        .form-group textarea {

            resize: vertical;

            min-height: 120px;

        }


        /* TWO COLUMNS */

        .form-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;

        }


        /* DISCOUNT */

        .discount-input {

            position: relative;

        }


        .discount-input input {

            padding-right: 55px;

        }


        .discount-icon {

            position: absolute;

            right: 15px;

            top: 50%;

            transform: translateY(-50%);

            color: #d4af37;

            font-weight: bold;

        }


        /* ERROR */

        .error {

            background: #fff0f0;

            border-left: 4px solid #d00000;

            color: #b00000;

            padding: 13px 15px;

            margin-bottom: 22px;

            border-radius: 4px;

            font-size: 14px;

        }


        /* BUTTONS */

        .button-row {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-top: 28px;

            padding-top: 25px;

            border-top: 1px solid #eee;

        }


        .update-btn {

            background: #111;

            color: white;

            padding: 13px 25px;

            border: none;

            border-radius: 5px;

            cursor: pointer;

            font-weight: bold;

            font-size: 14px;

            transition: 0.3s;

        }


        .update-btn:hover {

            background: #d4af37;

            color: #111;

            transform: translateY(-2px);

            box-shadow:
                0 7px 18px
                rgba(212,175,55,0.25);

        }


        .back-btn {

            background: #f3f3f3;

            color: #444;

            padding: 13px 20px;

            border-radius: 5px;

            text-decoration: none;

            font-weight: bold;

            font-size: 14px;

            transition: 0.3s;

        }


        .back-btn:hover {

            background: #e5e5e5;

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


            .form-container {

                width: 94%;

                margin-top: 30px;

            }


            .form-header {

                padding: 25px;

            }


            .form-content {

                padding: 25px;

            }


            .form-header h1 {

                font-size: 25px;

            }


            .form-row {

                grid-template-columns: 1fr;

                gap: 0;

            }


            .button-row {

                flex-direction: column;

                align-items: stretch;

            }


            .update-btn,

            .back-btn {

                width: 100%;

                text-align: center;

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



<!-- FORM -->

<div class="form-container">

    <div class="form-box">


        <div class="form-header">

            <h1>

                <span class="offer-symbol">🏷</span>

                Edit Offer

            </h1>

            <p>
                Update the selected Smart Mall offer.
            </p>

        </div>


        <div class="form-content">


            <?php if ($message != "") { ?>

                <div class="error">

                    <?php echo $message; ?>

                </div>

            <?php } ?>


            <form method="POST">


                <!-- TITLE -->

                <div class="form-group">

                    <label>

                        Offer Title
                        <span class="required">*</span>

                    </label>


                    <input
                        type="text"
                        name="title"
                        value="<?php
                            echo htmlspecialchars(
                                $offer['title']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- CATEGORY + DISCOUNT -->

                <div class="form-row">


                    <div class="form-group">

                        <label>

                            Category
                            <span class="required">*</span>

                        </label>


                        <select
                            name="category"
                            required
                        >

                            <option
                                value="Fashion"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Fashion'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Fashion
                            </option>


                            <option
                                value="Electronics"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Electronics'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Electronics
                            </option>


                            <option
                                value="Beauty"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Beauty'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Beauty
                            </option>


                            <option
                                value="Food"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Food'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Food
                            </option>


                            <option
                                value="Lifestyle"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Lifestyle'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Lifestyle
                            </option>


                            <option
                                value="Other"
                                <?php
                                if (
                                    $offer['category']
                                    == 'Other'
                                ) {
                                    echo 'selected';
                                }
                                ?>
                            >
                                Other
                            </option>

                        </select>

                    </div>



                    <div class="form-group">

                        <label>

                            Discount
                            <span class="required">*</span>

                        </label>


                        <div class="discount-input">

                            <input
                                type="text"
                                name="discount"
                                value="<?php
                                    echo htmlspecialchars(
                                        $offer['discount']
                                    );
                                ?>"
                                required
                            >


                            <span class="discount-icon">
                                %
                            </span>

                        </div>

                    </div>


                </div>



                <!-- DATE -->

                <div class="form-group">

                    <label>

                        Valid Until
                        <span class="required">*</span>

                    </label>


                    <input
                        type="date"
                        name="valid_until"
                        value="<?php
                            echo htmlspecialchars(
                                $offer['valid_until']
                            );
                        ?>"
                        required
                    >

                </div>



                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label>
                        Offer Description
                    </label>


                    <textarea
                        name="description"
                    ><?php
                        echo htmlspecialchars(
                            $offer['description']
                        );
                    ?></textarea>

                </div>



                <!-- BUTTONS -->

                <div class="button-row">


                    <button
                        type="submit"
                        name="update_offer"
                        class="update-btn"
                    >

                        ✓ Update Offer

                    </button>


                    <a
                        href="manage_offers.php"
                        class="back-btn"
                    >

                        ← Back to Offers

                    </a>


                </div>


            </form>


        </div>

    </div>

</div>



<footer class="footer">

    Smart Mall Admin Panel © 2026

    <br>

    <span>
        Offer Management System
    </span>

</footer>


</body>

</html>