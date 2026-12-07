<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include_once __DIR__ . "/dp.php";

$message = "";

if (isset($_POST['add_shop'])) {

    $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $floor = mysqli_real_escape_string($conn, $_POST['floor']);
    $shop_number = mysqli_real_escape_string($conn, $_POST['shop_number']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO shops
            (shop_name, category, floor, shop_number, description)
            VALUES
            ('$shop_name', '$category', '$floor', '$shop_number', '$description')";

    if (mysqli_query($conn, $sql)) {

        header("Location: manage_shops.php");
        exit();

    } else {

        $message = "Error: " . mysqli_error($conn);

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Shop | Smart Mall</title>

    <link rel="stylesheet" href="style.css">

    <style>

        /* =========================
           GLOBAL
        ========================= */

        body {
            margin: 0;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            color: #222;
        }

        * {
            box-sizing: border-box;
        }


        /* =========================
           HEADER
        ========================= */

        .add-header {

            height: 75px;

            padding: 0 6%;

            background: #0b0b0b;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow: 0 5px 20px rgba(0,0,0,0.15);

        }

        .add-logo {

            color: white;

            font-size: 23px;

            font-weight: bold;

            letter-spacing: 2px;

        }

        .add-logo span {

            color: #d4af37;

        }

        .dashboard-btn {

            background: #d4af37;

            color: #111;

            padding: 11px 20px;

            border-radius: 4px;

            font-weight: bold;

            font-size: 14px;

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

            font-size: 38px;

            margin: 0 0 7px;

        }

        .page-title p {

            color: #777;

            margin: 0;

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
           FORM HEADER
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

            font-size: 27px;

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

            color: #c00;

        }


        /* =========================
           INPUT
        ========================= */

        .form-group input,
        .form-group select,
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
        .form-group select:focus,
        .form-group textarea:focus {

            background: white;

            border-color: #d4af37;

            box-shadow:

                0 0 0 3px rgba(212,175,55,0.12);

        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {

            color: #aaa;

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
           SAVE BUTTON
        ========================= */

        .save-btn {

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

        .save-btn:hover {

            background: #d4af37;

            color: #111;

            transform: translateY(-2px);

            box-shadow:

                0 8px 20px rgba(212,175,55,0.25);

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

            .add-header {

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

                align-items: stretch;

                flex-direction: column-reverse;

            }

            .save-btn {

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

<header class="add-header">

    <div class="add-logo">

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

<main class="form-container">


    <!-- TITLE -->

    <div class="page-title">

        <h1>
            Add New Shop
        </h1>

        <p>
            Add a new shop to the Smart Mall directory.
        </p>

    </div>



    <!-- FORM -->

    <div class="form-box">


        <div class="form-heading">

            <div class="form-icon">
                🏬
            </div>

            <div>

                <h2>
                    Shop Information
                </h2>

                <p>
                    Enter the details of the new mall shop.
                </p>

            </div>

        </div>



        <?php if ($message != "") { ?>

            <div class="error">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>



        <form method="POST">


            <div class="form-grid">


                <!-- SHOP NAME -->

                <div class="form-group">

                    <label>
                        Shop Name
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="shop_name"
                        placeholder="Example: Fashion Hub"
                        required
                    >

                </div>


                <!-- CATEGORY -->

                <div class="form-group">

                    <label>
                        Category
                        <span class="required">*</span>
                    </label>

                    <select
                        name="category"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        <option value="Fashion">
                            Fashion
                        </option>

                        <option value="Electronics">
                            Electronics
                        </option>

                        <option value="Beauty">
                            Beauty
                        </option>

                        <option value="Lifestyle">
                            Lifestyle
                        </option>

                        <option value="Food">
                            Food
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                <!-- FLOOR -->

                <div class="form-group">

                    <label>
                        Floor
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="floor"
                        placeholder="Example: Ground Floor"
                        required
                    >

                </div>


                <!-- SHOP NUMBER -->

                <div class="form-group">

                    <label>
                        Shop Number
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="shop_number"
                        placeholder="Example: G-12"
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
                        placeholder="Enter shop description..."
                    ></textarea>

                </div>


            </div>


            <!-- BUTTONS -->

            <div class="button-area">


                <a
                    href="manage_shops.php"
                    class="back-btn"
                >
                    ← Back to Shops
                </a>


                <button
                    type="submit"
                    name="add_shop"
                    class="save-btn"
                >
                    ✓ Save Shop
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
        Shop Management System
    </span>

</footer>


</body>

</html>