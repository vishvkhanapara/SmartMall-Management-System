<?php

include_once __DIR__ . "/dp.php";

$message_status = "";

if (isset($_POST['send_message'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages
            (name, email, phone, subject, message)
            VALUES
            ('$name', '$email', '$phone', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        $message_status = "Message sent successfully!";
    } else {
        $message_status = "Something went wrong.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Smart Mall</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

</head>

<body>


<!-- ================= HEADER ================= -->

<header class="main-header">

    <div class="logo">
        SMART <span>MALL</span>
    </div>

    <nav>

        <a href="index.php">Home</a>

        <a href="index.php#shops">Shops</a>

        <a href="index.php#offers">Offers</a>

        <a href="index.php#events">Events</a>

        <a href="contact.php">Contact</a>

    </nav>

</header>


<!-- ================= CONTACT HERO ================= -->

<section class="contact-hero">

    <div class="contact-hero-content">

        <div class="contact-label">
            SMART MALL
        </div>

        <h1>
            Contact Us
        </h1>

        <p>
            Have a question, suggestion or need assistance?
            Our team is here to help you.
        </p>

    </div>

</section>


<!-- ================= CONTACT SECTION ================= -->

<section class="contact-section">

    <div class="contact-wrapper">


        <!-- LEFT INFORMATION -->

        <div class="contact-info">

            <div class="contact-small-title">
                GET IN TOUCH
            </div>

            <h2>
                We'd Love To<br>
                <span>Hear From You.</span>
            </h2>

            <p class="contact-description">
                Whether you have a question about our shops,
                offers, events or anything else, feel free
                to contact Smart Mall.
            </p>


            <div class="contact-info-item">

                <div class="contact-icon">
                    📍
                </div>

                <div>

                    <h3>
                        Visit Us
                    </h3>

                    <p>
                        Smart Mall<br>
                        Shopping & Lifestyle Centre
                    </p>

                </div>

            </div>


            <div class="contact-info-item">

                <div class="contact-icon">
                    📞
                </div>

                <div>

                    <h3>
                        Call Us
                    </h3>

                    <p>
                        +91 74860 90578
                    </p>

                </div>

            </div>


            <div class="contact-info-item">

                <div class="contact-icon">
                    ✉️
                </div>

                <div>

                    <h3>
                        Email Us
                    </h3>

                    <p>
                        vishukhanpara@gmail.com
                    </p>

                </div>

            </div>

        </div>


        <!-- CONTACT FORM -->

        <div class="contact-form-box">

            <div class="form-heading">

                <div class="contact-small-title">
                    SEND MESSAGE
                </div>

                <h2>
                    Get In Touch
                </h2>

                <p>
                    Fill out the form below and we'll
                    get back to you soon.
                </p>

            </div>


            <?php if ($message_status != "") { ?>

                <div class="contact-success">

                    <?php echo htmlspecialchars($message_status); ?>

                </div>

            <?php } ?>


            <form method="POST">


                <div class="contact-row">

                    <div class="contact-field">

                        <label>
                            Your Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your name"
                            required
                        >

                    </div>


                    <div class="contact-field">

                        <label>
                            Your Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >

                    </div>

                </div>


                <div class="contact-row">

                    <div class="contact-field">

                        <label>
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            placeholder="Enter phone number"
                        >

                    </div>


                    <div class="contact-field">

                        <label>
                            Subject
                        </label>

                        <input
                            type="text"
                            name="subject"
                            placeholder="Enter subject"
                        >

                    </div>

                </div>


                <div class="contact-field">

                    <label>
                        Your Message
                    </label>

                    <textarea
                        name="message"
                        rows="6"
                        placeholder="Write your message here..."
                        required
                    ></textarea>

                </div>


                <button
                    type="submit"
                    name="send_message"
                    class="contact-submit"
                >

                    Send Message

                    <span>
                        →
                    </span>

                </button>

            </form>

        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->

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


<!-- ================= CONTACT PAGE CSS ================= -->

<style>

body {
    font-family: "Montserrat", sans-serif;
}


/* ================= CONTACT HERO ================= */

.contact-hero {

    min-height: 390px;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            135deg,
            rgba(0,0,0,.94),
            rgba(35,27,12,.90),
            rgba(0,0,0,.94)
        );

    color: white;
}

.contact-hero::before {

    content: "";

    position: absolute;

    width: 500px;
    height: 500px;

    left: -250px;
    top: -250px;

    border: 1px solid rgba(212,169,79,.25);

    border-radius: 50%;
}

.contact-hero::after {

    content: "";

    position: absolute;

    width: 400px;
    height: 400px;

    right: -200px;
    bottom: -200px;

    border: 1px solid rgba(212,169,79,.20);

    border-radius: 50%;
}

.contact-hero-content {

    position: relative;

    z-index: 2;

    width: 90%;

    max-width: 800px;
}

.contact-label {

    color: #e2bd67;

    font-size: 12px;

    font-weight: 800;

    letter-spacing: 5px;

    margin-bottom: 18px;
}

.contact-hero h1 {

    font-family: "Playfair Display", serif;

    font-size: clamp(50px, 7vw, 80px);

    line-height: 1;

    margin-bottom: 20px;
}

.contact-hero p {

    max-width: 600px;

    margin: auto;

    color: #bbbbbb;

    font-size: 15px;

    line-height: 1.8;
}


/* ================= CONTACT SECTION ================= */

.contact-section {

    background: #f7f7f7;

    padding: 100px 5%;
}

.contact-wrapper {

    max-width: 1250px;

    margin: auto;

    display: grid;

    grid-template-columns: .9fr 1.1fr;

    gap: 70px;

    align-items: start;
}


/* ================= CONTACT INFO ================= */

.contact-small-title {

    color: #a77a25;

    font-size: 12px;

    font-weight: 800;

    letter-spacing: 4px;

    margin-bottom: 12px;
}

.contact-info h2 {

    font-family: "Playfair Display", serif;

    font-size: 48px;

    line-height: 1.1;

    color: #111;

    margin-bottom: 20px;
}

.contact-info h2 span {

    color: #b18a32;
}

.contact-description {

    color: #777;

    font-size: 14px;

    line-height: 1.9;

    max-width: 500px;

    margin-bottom: 40px;
}


/* ================= INFO ITEMS ================= */

.contact-info-item {

    display: flex;

    align-items: center;

    gap: 18px;

    margin-bottom: 25px;

    padding: 18px;

    background: white;

    border: 1px solid #e7e7e7;

    transition: .3s;
}

.contact-info-item:hover {

    transform: translateX(6px);

    border-color: #d4a94f;

    box-shadow: 0 10px 30px rgba(0,0,0,.07);
}

.contact-icon {

    width: 52px;

    height: 52px;

    min-width: 52px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #f8f1e3;

    border-radius: 50%;

    font-size: 22px;
}

.contact-info-item h3 {

    font-size: 15px;

    margin-bottom: 3px;

    color: #111;
}

.contact-info-item p {

    color: #777;

    font-size: 12px;

    line-height: 1.6;
}


/* ================= FORM BOX ================= */

.contact-form-box {

    background: white;

    padding: 45px;

    border: 1px solid #e5e5e5;

    box-shadow:
        0 20px 60px rgba(0,0,0,.08);

    position: relative;
}

.contact-form-box::before {

    content: "";

    position: absolute;

    left: 0;
    top: 0;

    width: 100%;

    height: 4px;

    background:
        linear-gradient(
            90deg,
            #111,
            #d4a94f,
            #111
        );
}

.form-heading h2 {

    font-family: "Playfair Display", serif;

    font-size: 36px;

    color: #111;

    margin-bottom: 8px;
}

.form-heading p {

    color: #888;

    font-size: 13px;

    margin-bottom: 30px;
}


/* ================= SUCCESS ================= */

.contact-success {

    padding: 14px 16px;

    margin-bottom: 25px;

    background: #edf8ef;

    border-left: 4px solid #36a852;

    color: #287a38;

    font-size: 13px;

    font-weight: 600;
}


/* ================= FORM ================= */

.contact-row {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 18px;
}

.contact-field {

    margin-bottom: 20px;
}

.contact-field label {

    display: block;

    font-size: 12px;

    font-weight: 800;

    color: #333;

    margin-bottom: 8px;
}

.contact-field input,
.contact-field textarea {

    width: 100%;

    padding: 14px;

    border: 1px solid #dddddd;

    background: #fafafa;

    color: #222;

    outline: none;

    font-family: "Montserrat", sans-serif;

    font-size: 13px;

    transition: .25s;

    resize: vertical;
}

.contact-field input {

    height: 48px;
}

.contact-field input:focus,
.contact-field textarea:focus {

    background: white;

    border-color: #d4a94f;

    box-shadow:
        0 0 0 3px rgba(212,169,79,.12);
}

.contact-field input::placeholder,
.contact-field textarea::placeholder {

    color: #aaa;
}


/* ================= SEND BUTTON ================= */

.contact-submit {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 15px;

    padding: 15px 28px;

    background: #111;

    color: white;

    border: 1px solid #111;

    font-family: "Montserrat", sans-serif;

    font-size: 13px;

    font-weight: 800;

    cursor: pointer;

    transition: .3s;
}

.contact-submit span {

    font-size: 20px;

    line-height: 1;

    transition: .3s;
}

.contact-submit:hover {

    background: #d4a94f;

    color: #111;

    border-color: #d4a94f;

    transform: translateY(-3px);

    box-shadow:
        0 12px 30px rgba(212,169,79,.25);
}

.contact-submit:hover span {

    transform: translateX(5px);
}


/* ================= MOBILE ================= */

@media(max-width: 900px) {

    .contact-wrapper {

        grid-template-columns: 1fr;

        gap: 45px;
    }

    .contact-info h2 {

        font-size: 42px;
    }

}

@media(max-width: 600px) {

    .contact-section {

        padding: 70px 5%;
    }

    .contact-hero {

        min-height: 320px;
    }

    .contact-hero h1 {

        font-size: 50px;
    }

    .contact-info h2 {

        font-size: 36px;
    }

    .contact-form-box {

        padding: 28px 20px;
    }

    .contact-row {

        grid-template-columns: 1fr;
        gap: 0;
    }

    .contact-submit {

        width: 100%;
    }

}

</style>

</body>

</html>