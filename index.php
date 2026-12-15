<?php

declare(strict_types=1);

$hotelName = "The Amani Haven";
$islandName = "Amani Island";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Amani Haven</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <header>
        <h1><?= $hotelName ?></h1>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#rooms">Rooms</a></li>
                <li><a href="#experience">Experiences</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section id="home">
            <div>
                <h2>Welcome to Amani Island</h2>
                <p>
                    The Amani Haven is an retreat designed for couples to relax and
                    rekindle their romance. Enjoy the exclusive experiences and the
                    beautiful ambiance and unbeatable services by our experienced staff.
                </p>
            </div>
            <div> <img src="images/Hero.jpeg" alt="Tropical island and ocean view"></div>
        </section>

        <section id="rooms">
            <h3>our rooms</h3>
        </section>

        <section id="experience">
            <h3>Hotel Experiences</h3>
        </section>

        <section id="contact">
            <h3>Our Contacts</h3>
        </section>
    </main>
</body>

</html>