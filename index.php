<?php

include_once __DIR__ . "/dp.php";

/* Shops */
$shops = mysqli_query(
    $conn,
    "SELECT * FROM shops ORDER BY id DESC LIMIT 6"
);

/* Offers */
$offers = mysqli_query(
    $conn,
    "SELECT * FROM offers ORDER BY id DESC LIMIT 6"
);

/* Events */
$events = mysqli_query(
    $conn,
    "SELECT * FROM events ORDER BY event_date ASC LIMIT 4"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Mall | Shopping, Dining & Entertainment</title>

    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>

        /* =====================================================
           PREMIUM HOME PAGE
           ===================================================== */

        body {
            font-family: "Montserrat", sans-serif;
        }

        /* ================= HERO ================= */

        .premium-hero {

            min-height: 720px;

            position: relative;

            display: flex;

            align-items: center;

            overflow: hidden;

            background:
                linear-gradient(
                    90deg,
                    rgba(0,0,0,.88) 0%,
                    rgba(0,0,0,.65) 45%,
                    rgba(0,0,0,.25) 100%
                ),
                url("mall-hero.png")
                center/cover no-repeat;

        }

        .premium-hero::before {

            content: "";

            position: absolute;

            width: 600px;
            height: 600px;

            right: -200px;
            top: -180px;

            border-radius: 50%;

            border: 1px solid rgba(230,190,90,.35);

        }

        .premium-hero::after {

            content: "";

            position: absolute;

            width: 350px;
            height: 350px;

            right: 80px;
            bottom: -200px;

            border-radius: 50%;

            background: rgba(212,169,79,.10);

            filter: blur(3px);

        }

        .hero-inner {

            width: 90%;

            max-width: 1250px;

            margin: auto;

            position: relative;

            z-index: 2;

            color: white;

        }

        .hero-tag {

            display: inline-flex;

            align-items: center;

            gap: 10px;

            padding: 9px 16px;

            border: 1px solid rgba(230,190,90,.5);

            color: #f0d58a;

            font-size: 12px;

            font-weight: 700;

            letter-spacing: 3px;

            margin-bottom: 25px;

        }

        .hero-tag::before {

            content: "";

            width: 7px;
            height: 7px;

            background: #d4a94f;

            border-radius: 50%;

        }

        .hero-title {

            max-width: 800px;

            font-family: "Playfair Display", serif;

            font-size: clamp(55px, 8vw, 105px);

            line-height: .95;

            margin-bottom: 25px;

            letter-spacing: -2px;

        }

        .hero-title span {

            color: #e2bd67;

        }

        .hero-description {

            max-width: 600px;

            color: #dddddd;

            font-size: 17px;

            line-height: 1.8;

            margin-bottom: 35px;

        }

        .hero-buttons {

            display: flex;

            flex-wrap: wrap;

            gap: 15px;

        }

        .hero-primary {

            display: inline-block;

            padding: 15px 30px;

            background: #d4a94f;

            color: #111;

            font-weight: 800;

            transition: .3s;

        }

        .hero-primary:hover {

            background: #fff;

            transform: translateY(-3px);

        }

        .hero-secondary {

            display: inline-block;

            padding: 15px 30px;

            border: 1px solid rgba(255,255,255,.5);

            color: white;

            font-weight: 700;

            transition: .3s;

        }

        .hero-secondary:hover {

            background: white;

            color: #111;

            transform: translateY(-3px);

        }


        /* ================= HERO STATS ================= */

        .hero-stats {

            display: flex;

            gap: 45px;

            margin-top: 55px;

        }

        .hero-stat strong {

            display: block;

            font-size: 27px;

            color: #e6c575;

        }

        .hero-stat span {

            color: #aaa;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 1px;

        }


        /* ================= SECTION ================= */

        .premium-section {

            padding: 100px 5%;

            max-width: 1400px;

            margin: auto;

        }

        .premium-heading {

            display: flex;

            justify-content: space-between;

            align-items: end;

            gap: 30px;

            margin-bottom: 45px;

        }

        .heading-label {

            color: #a77a25;

            font-size: 12px;

            font-weight: 800;

            letter-spacing: 4px;

            margin-bottom: 8px;

        }

        .premium-heading h2 {

            font-family: "Playfair Display", serif;

            font-size: 48px;

            line-height: 1.1;

        }

        .heading-description {

            max-width: 400px;

            color: #777;

            font-size: 14px;

            line-height: 1.8;

        }


        /* ================= SHOP GRID ================= */

        .premium-shop-grid {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 22px;

        }

        .premium-shop {

            position: relative;

            min-height: 260px;

            padding: 35px;

            background: #fff;

            border: 1px solid #e8e8e8;

            overflow: hidden;

            transition: .35s;

        }

        .premium-shop:hover {

            transform: translateY(-8px);

            border-color: #d4a94f;

            box-shadow: 0 20px 50px rgba(0,0,0,.10);

        }

        .shop-number {

            position: absolute;

            top: 20px;

            right: 25px;

            font-size: 45px;

            font-weight: 800;

            color: #f1eee8;

        }

        .shop-icon {

            width: 62px;

            height: 62px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #f8f2e6;

            color: #a77a25;

            font-size: 28px;

            border-radius: 50%;

            margin-bottom: 25px;

        }

        .premium-shop h3 {

            font-family: "Playfair Display", serif;

            font-size: 25px;

            margin-bottom: 7px;

        }

        .shop-category {

            color: #a77a25;

            font-size: 12px;

            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: 1px;

            margin-bottom: 18px;

        }

        .shop-location {

            color: #777;

            font-size: 13px;

        }


        /* ================= OFFERS ================= */

        .premium-offers {

            background: #111;

            color: white;

            max-width: none;

        }

        .premium-offers .premium-heading h2 {

            color: white;

        }

        .premium-offers .heading-description {

            color: #999;

        }

        .offer-grid {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 22px;

        }

        .premium-offer {

            min-height: 300px;

            position: relative;

            padding: 35px;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #29200e,
                    #151515
                );

            border: 1px solid rgba(212,169,79,.25);

            transition: .35s;

        }

        .premium-offer:hover {

            transform: translateY(-8px);

            border-color: #d4a94f;

            box-shadow: 0 20px 50px rgba(0,0,0,.35);

        }

        .offer-circle {

            position: absolute;

            width: 180px;

            height: 180px;

            right: -80px;

            top: -80px;

            border-radius: 50%;

            border: 1px solid rgba(212,169,79,.25);

        }

        .offer-discount {

            display: inline-block;

            padding: 9px 15px;

            background: #d4a94f;

            color: #111;

            font-size: 13px;

            font-weight: 900;

            margin-bottom: 35px;

        }

        .premium-offer h3 {

            font-family: "Playfair Display", serif;

            font-size: 27px;

            margin-bottom: 13px;

        }

        .premium-offer p {

            color: #aaa;

            font-size: 13px;

            line-height: 1.8;

            margin-bottom: 25px;

        }

        .offer-date {

            color: #e2bd67;

            font-size: 11px;

            font-weight: 700;

            letter-spacing: 1px;

            text-transform: uppercase;

        }


        /* ================= EVENTS ================= */

        .premium-event-list {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;

        }

        .premium-event {

            display: flex;

            align-items: center;

            padding: 25px;

            background: white;

            border: 1px solid #e5e5e5;

            transition: .3s;

        }

        .premium-event:hover {

            transform: translateY(-5px);

            border-color: #d4a94f;

            box-shadow: 0 15px 35px rgba(0,0,0,.08);

        }

        .event-calendar {

            width: 80px;

            min-width: 80px;

            height: 90px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            background: #111;

            color: white;

            margin-right: 22px;

        }

        .event-calendar strong {

            font-size: 30px;

            line-height: 1;

            color: #e2bd67;

        }

        .event-calendar span {

            font-size: 11px;

            margin-top: 7px;

            letter-spacing: 1px;

        }

        .premium-event h3 {

            font-family: "Playfair Display", serif;

            font-size: 22px;

            margin-bottom: 8px;

        }

        .premium-event p {

            color: #777;

            font-size: 12px;

            margin: 3px 0;

        }


        /* ================= CTA ================= */

        .premium-cta {

            position: relative;

            padding: 100px 20px;

            text-align: center;

            background:
                linear-gradient(
                    135deg,
                    #111,
                    #2b210e,
                    #111
                );

            color: white;

            overflow: hidden;

        }

        .premium-cta::before {

            content: "";

            position: absolute;

            width: 400px;

            height: 400px;

            left: -200px;

            top: -200px;

            border-radius: 50%;

            border: 1px solid rgba(212,169,79,.2);

        }

        .premium-cta h2 {

            position: relative;

            font-family: "Playfair Display", serif;

            font-size: 50px;

            margin-bottom: 12px;

        }

        .premium-cta p {

            position: relative;

            color: #aaa;

            margin-bottom: 30px;

        }

        .premium-cta a {

            position: relative;

            display: inline-block;

            padding: 15px 32px;

            background: #d4a94f;

            color: #111;

            font-weight: 800;

            transition: .3s;

        }

        .premium-cta a:hover {

            background: white;

            transform: translateY(-3px);

        }


        /* ================= MOBILE ================= */

        @media(max-width: 900px) {

            .premium-shop-grid,
            .offer-grid {

                grid-template-columns: repeat(2, 1fr);

            }

            .premium-event-list {

                grid-template-columns: 1fr;

            }

        }

        @media(max-width: 650px) {

            .premium-hero {

                min-height: 650px;

            }

            .hero-title {

                font-size: 55px;

            }

            .hero-stats {

                gap: 20px;

                flex-wrap: wrap;

            }

            .premium-heading {

                display: block;

            }

            .heading-description {

                margin-top: 15px;

            }

            .premium-heading h2 {

                font-size: 38px;

            }

            .premium-shop-grid,
            .offer-grid {

                grid-template-columns: 1fr;

            }

            .premium-section {

                padding: 70px 5%;

            }

            .premium-cta h2 {

                font-size: 38px;

            }

        }
        

    </style>

</head>

<body>


<!-- =====================================================
     HEADER
     ===================================================== -->

<header class="main-header">

    <div class="logo">
        SMART <span>MALL</span>
    </div>

    <nav>

        <a href="index.php">Home</a>

        <a href="#shops">Shops</a>

        <a href="#offers">Offers</a>

        <a href="#events">Events</a>

        <a href="contact.php">Contact</a>

    </nav>

</header>


<!-- =====================================================
     PREMIUM HERO
     ===================================================== -->

<section class="premium-hero">

    <div class="hero-inner">

        <div class="hero-tag">
            WELCOME TO SMART MALL
        </div>

        <h1 class="hero-title">
            Where Shopping<br>
            Meets <span>Experience.</span>
        </h1>

        <p class="hero-description">
            Discover premium shopping, delicious dining,
            exciting entertainment and unforgettable moments
            — all under one roof.
        </p>

        <div class="hero-buttons">

            <a href="#shops" class="hero-primary">
                Explore Shops →
            </a>

            <a href="#offers" class="hero-secondary">
                View Offers
            </a>

        </div>

        <div class="hero-stats">

            <div class="hero-stat">

                <strong>
                    <?php
                    $shop_total = mysqli_query(
                        $conn,
                        "SELECT id FROM shops"
                    );

                    echo mysqli_num_rows($shop_total);
                    ?>+
                </strong>

                <span>Shops</span>

            </div>

            <div class="hero-stat">

                <strong>
                    <?php
                    $offer_total = mysqli_query(
                        $conn,
                        "SELECT id FROM offers"
                    );

                    echo mysqli_num_rows($offer_total);
                    ?>+
                </strong>

                <span>Offers</span>

            </div>

            <div class="hero-stat">

                <strong>
                    <?php
                    $event_total = mysqli_query(
                        $conn,
                        "SELECT id FROM events"
                    );

                    echo mysqli_num_rows($event_total);
                    ?>+
                </strong>

                <span>Events</span>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     SHOPS
     ===================================================== -->

<section class="premium-section" id="shops">

    <div class="premium-heading">

        <div>

            <div class="heading-label">
                DISCOVER
            </div>

            <h2>
                Explore Our Shops
            </h2>

        </div>

        <p class="heading-description">
            From fashion and electronics to beauty,
            lifestyle and dining, discover everything
            you need at Smart Mall.
        </p>

    </div>


    <div class="premium-shop-grid">

        <?php if (mysqli_num_rows($shops) > 0) { ?>

            <?php
            $shop_number = 1;
            ?>

            <?php while ($shop = mysqli_fetch_assoc($shops)) { ?>

                <?php

                $category = strtolower(
                    trim($shop['category'])
                );

                $icon = "🛍️";

                if ($category == "fashion") {
                    $icon = "👗";
                } elseif ($category == "electronics") {
                    $icon = "💻";
                } elseif ($category == "beauty") {
                    $icon = "💄";
                } elseif ($category == "food") {
                    $icon = "🍽️";
                } elseif ($category == "lifestyle") {
                    $icon = "✨";
                }

                ?>

                <div class="premium-shop">

                    <div class="shop-number">
                        <?php
                        echo str_pad(
                            $shop_number,
                            2,
                            "0",
                            STR_PAD_LEFT
                        );
                        ?>
                    </div>

                    <div class="shop-icon">
                        <?php echo $icon; ?>
                    </div>

                    <h3>
                        <?php
                        echo htmlspecialchars(
                            $shop['shop_name']
                        );
                        ?>
                    </h3>

                    <div class="shop-category">
                        <?php
                        echo htmlspecialchars(
                            $shop['category']
                        );
                        ?>
                    </div>

                    <div class="shop-location">
                        📍
                        <?php
                        echo htmlspecialchars(
                            $shop['floor']
                        );
                        ?>

                        &nbsp; • &nbsp;

                        <?php
                        echo htmlspecialchars(
                            $shop['shop_number']
                        );
                        ?>
                    </div>

                </div>

                <?php
                $shop_number++;
                ?>

            <?php } ?>

        <?php } else { ?>

            <p>
                No shops available at the moment.
            </p>

        <?php } ?>

    </div>

</section>


<!-- =====================================================
     OFFERS
     ===================================================== -->

<section class="premium-section premium-offers"
         id="offers">

    <div class="premium-heading">

        <div>

            <div class="heading-label">
                SPECIAL OFFERS
            </div>

            <h2>
                Don't Miss Out
            </h2>

        </div>

        <p class="heading-description">
            Enjoy exclusive discounts and special
            promotions from our stores.
        </p>

    </div>


    <div class="offer-grid">

        <?php if (mysqli_num_rows($offers) > 0) { ?>

            <?php while ($offer = mysqli_fetch_assoc($offers)) { ?>

                <div class="premium-offer">

                    <div class="offer-circle"></div>

                    <div class="offer-discount">

                        <?php
                        echo htmlspecialchars(
                            $offer['discount']
                        );
                        ?>

                    </div>

                    <h3>

                        <?php
                        echo htmlspecialchars(
                            $offer['title']
                        );
                        ?>

                    </h3>

                    <p>

                        <?php
                        echo htmlspecialchars(
                            $offer['description']
                        );
                        ?>

                    </p>

                    <div class="offer-date">

                        VALID UNTIL

                        &nbsp;

                        <?php
                        echo htmlspecialchars(
                            $offer['valid_until']
                        );
                        ?>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>
                No special offers available.
            </p>

        <?php } ?>

    </div>

</section>


<!-- =====================================================
     EVENTS
     ===================================================== -->

<section class="premium-section" id="events">

    <div class="premium-heading">

        <div>

            <div class="heading-label">
                WHAT'S HAPPENING
            </div>

            <h2>
                Upcoming Events
            </h2>

        </div>

        <p class="heading-description">
            Stay connected with the latest celebrations,
            activities and special events at Smart Mall.
        </p>

    </div>


    <div class="premium-event-list">

        <?php if (mysqli_num_rows($events) > 0) { ?>

            <?php while ($event = mysqli_fetch_assoc($events)) { ?>

                <div class="premium-event">

                    <div class="event-calendar">

                        <strong>

                            <?php
                            echo date(
                                "d",
                                strtotime(
                                    $event['event_date']
                                )
                            );
                            ?>

                        </strong>

                        <span>

                            <?php
                            echo date(
                                "M",
                                strtotime(
                                    $event['event_date']
                                )
                            );
                            ?>

                        </span>

                    </div>

                    <div>

                        <h3>

                            <?php
                            echo htmlspecialchars(
                                $event['event_name']
                            );
                            ?>

                        </h3>

                        <p>

                            📍
                            <?php
                            echo htmlspecialchars(
                                $event['location']
                            );
                            ?>

                        </p>

                        <p>

                            🕐
                            <?php
                            echo htmlspecialchars(
                                $event['event_time']
                            );
                            ?>

                        </p>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>
                No upcoming events.
            </p>

        <?php } ?>

    </div>

</section>


<!-- =====================================================
     CONTACT CTA
     ===================================================== -->

<section class="premium-cta">

    <div class="cta-content">

        <div class="cta-label">
            SMART MALL
        </div>

        <h2>
            Need Assistance?
        </h2>

        <p>
            Have a question about Smart Mall?
            Our team is ready to help.
        </p>

        <a href="contact.php" class="contact-smart-btn">
            Contact Smart Mall
            <span>→</span>
        </a>

    </div>

</section>


<!-- =====================================================
     FOOTER
     ===================================================== -->

<footer>

    <div class="footer-logo">
        SMART MALL
    </div>

    <p>
        Your destination for shopping,
        dining & entertainment.
    </p>

    <p>
        © 2026 Smart Mall.
        All Rights Reserved.
    </p>


</footer>




</body>

</html>