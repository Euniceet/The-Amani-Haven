<?php

declare(strict_types=1);

$hotelName = "The Amani Haven Hotel";
$islandName = "Amani Island";

$standardImages = [
    "Images/standard room 1.jpg",
    "Images/standard 1.jpg",
    "Images/standard 2.jpg",
    "Images/standard 3.jpg",
    "Images/standard 4.jpg"
];

$superiorImages = [
    "Images/superior 1.jpg",
    "Images/superior 2.jpg",
    "Images/superior 3.jpg",
    "Images/superior 4.jpg",
    "Images/superior 5.jpg",
    "Images/superior 6.jpg",
];

$honeymoonImages = [
    "Images/honeymoon 1.jpg",
    "Images/honeymoon 2.jpg",
    "Images/honeymoon 3.jpg",
    "Images/honeymoon 4.jpg",
    "Images/honeymoon 5.jpg",
    "Images/honeymoon 6.jpg",
];

$diningImages = [
    "Images/dining 1.jpg",
    "Images/dining 2.jpg",
    "Images/dining 3.jpg",
    "Images/dining 4.jpg",
    "Images/dining 5.jpg",
    "Images/dining 6.jpg",
];

$scubadivingImages = [
    "Images/scuba diving 1.jpg",
    "Images/scuba diving 2.jpg",
    "Images/scuba diving 3.jpg",
    "Images/scuba diving 4.jpg",
    "Images/scuba diving 5.jpg",
];

$cinemaImages = [
    "Images/cinema 1.jpg",
    "Images/cinema 2.jpg",
    "Images/cinema 3.jpg",
    "Images/cinema 4.jpg",
    "Images/cinema 5.jpg",
];

$honeymoonerImages = [
    "Images/honeymooner 1.jpg",
    "Images/honeymooner 2.jpg",
    "Images/honeymooner 3.jpg",
    "Images/honeymooner 4.jpg",
    "Images/honeymooner 5.jpg",
    "Images/honeymooner 6.jpg",
];

$currentImage = isset($_GET['image']) ? (int) $_GET['image'] : 0;

if (isset($_GET['next'])) {
    $currentImage = ($currentImage + 1) % count($standardImages);
}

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
        <h1><?= $islandName ?></h1>
        <img src="Images/amani-haven-logo.png" alt="The Amani haven hotel logo">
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
            <div class="booking-banner">
                <div>
                    <label>Check-in</label>
                    <input type="date">
                </div>

                <div>
                    <label>Check-out</label>
                    <input type="date">
                </div>

                <div>
                    <label>Guests</label>
                    <select>
                        <option>2 Adults</option>
                        <option>1 Adult</option>
                        <option>3 Adults</option>
                        <option>4 Adults</option>
                    </select>
                </div>

                <button>Book now</button>
            </div>
            <video autoplay muted loop playsinline>
                <source src="Videos/amani-beach.mp4" type="video/mp4">
            </video>

            <div class="hero-content">
                <h2>Welcome to <?= $hotelName ?></h2>
                <p>
                    A private escape for romance, relaxation and
                    unforgettable island experiences.
                </p>
                <button>Explore our rooms</button>
            </div>
        </section>

        <section id="rooms">
            <h2>our rooms</h2>
            <p class="rooms-intro">
                Discover thoughtfully designed spaces where tropical comfort meets
                romance and relaxation. Whether you're visiting for a peaceful getaway
                or a romantic escape, we have a room for you.
            </p>
            <div class="room-containers">
                <div class="standard" id="standard-room">
                    <div class="room-preview-container">
                        <img
                            src="<?= $standardImages[0] ?>"
                            alt="Standard room at The Amani Haven"
                            class="room-preview"
                            onclick="openGallery()">
                        <span class="gallery-label" onclick="openGallery()">
                            View gallery
                        </span>
                    </div>
                    <h3>Stardand Room</h3>
                    <p>Comfortable tropical inspired accommodation for a relaxing day on an island</p>
                </div>
                <div class="superior">
                    <div class="room-preview-container">
                        <img
                            src="<?= $superiorImages[0] ?>"
                            alt="Superior room at the Amani haven hotel" class="room-preview" onclick="openSuperiorGallery()">

                        <span class="gallery-label" onclick="openSuperiorGallery()">view gallery</span>
                    </div>
                    <h3>Superior room</h3>
                    <p>More space, beautiful ocean view and special touches for couples</p>

                </div>
                <div class="honeymoon">
                    <div class="room-preview-container">
                        <img
                            src="<?= $honeymoonImages[0] ?>"
                            alt="Honeymoon suite at The Amani Haven"
                            class="room-preview"
                            onclick="openHoneymoonGallery()">

                        <span class="gallery-label" onclick="openHoneymoonGallery()">
                            View gallery
                        </span>

                    </div>
                    <h3>Honeymoon Suite</h3>
                    <p>A private escape with an exclusive atmosphere for couples and honemooners. </p>
                </div>
            </div>
        </section>

        <section id="experience">
            <h2>Hotel Experiences</h2>
            <div class="experience-container">
                <div class="experience-card">
                    <div class="experience-image-container">
                        <img
                            id="dining-image"
                            src="<?= $diningImages[0] ?>"
                            alt="Dining at Amani Haven">
                        <div class="carousel-controls">
                            <button onclick="previousDiningImage()">&#10094;</button>

                            <div class="carousel-dots" id="dining-dots">
                                <span class="active"></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <button onclick="nextDiningImage()">&#10095;</button>
                        </div>
                    </div>
                    <h3>Dinning</h3>
                    <p>Enjoy intimate beachfront dinners, exquisite cuisine and unforgetable sunset moments</p>
                </div>
                <div class="experience-card">
                    <div class="experience-image-container">
                        <img id="scubadiving-Image" src="<?= $scubadivingImages[0] ?>" alt="scuba diving at Amani haven">
                        <div class="carousel-controls">
                            <button onclick="previousScubadivingImage()">&#10094;</button>

                            <div class="carousel-dots" id="scubadiving-dots">
                                <span class="active"></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <button onclick="nextScubadivingImage()">&#10095;</button>
                        </div>
                    </div>
                    <h3>Scuba diving</h3>
                    <p>Explore colorful coral reefs and discover the beauty of the islands underwater world</p>
                </div>
                <div class="experience-card">
                    <div class="experience-image-container">
                        <img id="cinema-image" src="<?= $cinemaImages[0] ?>" alt="Private cinema at Amani haven">
                        <div class="carousel-controls">
                            <button onclick="previousCinemaImage()">&#10094;</button>

                            <div class="carousel-dots" id="cinema-dots">
                                <span class="active"></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <button onclick="nextCinemaImage()">&#10095;</button>
                        </div>
                    </div>
                    <h3>Cinema</h3>
                    <p>Relax with a private movie experience in a cosy setting for romantic evenings</p>
                </div>
                <div class="experience-card">
                    <div class="experience-image-container">
                        <img id="honeymooner-image" src="<?= $honeymoonerImages[0] ?>" alt="Honeymoon at Amani haven">
                        <div class="carousel-controls">
                            <button onclick="previousHoneymoonerImage()">&#10094;</button>

                            <div class="carousel-dots" id="honeymooner-dots">
                                <span class="active"></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <button onclick="nextHoneymoonerImage()">&#10095;</button>
                        </div>
                    </div>
                    <h3>Honeymoon</h3>
                    <p>Celebrate love with romantic surprizes, luxurious comfort and unforgettable moments together</p>
                </div>
            </div>
        </section>

        <section id="contact">
            <h2>Contact and Reservations</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <p>Planning your island escape? Our team is ready to help you make your stay unforgettable.</p>
                    <p><strong>Location:</strong> Amani Island</p>
                    <p><strong>Email:</strong> reservations@amanihaven.com</p>
                    <p><strong>Phone:</strong> +46 000 000 000</p>
                </div>
            </div>
        </section>
        </section>
        <footer>
            <h3>The Amani Haven Hotel</h3>
            <p>
                A private escape for romance, relaxing and unforgatable experiences
            </p>
            <p>&copy; 2026 The Amani Haven Hotel. All rights reserved</p>
        </footer>
    </main>
    <div id="gallery-lightbox" class="lightbox">
        <button class="close-gallery" onclick="closeGallery()">
            &times;
        </button>
        <img id="gallery-image" src="" alt="Standard room">
        <button class="gallery-prev" onclick="previousImage()">
            &#10094;
        </button>
        <button class="gallery-next" onclick="nextImage()">
            &#10095;
        </button>
    </div>

    <div id="superior-lightbox" class="lightbox">
        <button class="close-gallery" onclick="closeSuperiorGallery()">
            &times;
        </button>
        <img id="superior-gallery-image" src="" alt="Superior room">
        <button class="gallery-prev" onclick="previousSuperiorImage()">
            &#10094;
        </button>
        <button class="gallery-next" onclick="nextSuperiorImage()">
            &#10095;
        </button>
    </div>

    <div id="honeymoon-lightbox" class="lightbox">
        <button class="close-gallery" onclick="closeHoneymoonGallery()">
            &times;
        </button>
        <img id="honeymoon-gallery-image" src="" alt="Honeymmon suite">
        <button class="gallery-prev" onclick="previousHoneymoonImage()">
            &#10094;
        </button>
        <button class="gallery-next" onclick="nextHoneymoonImage()">
            &#10095;
        </button>
    </div>

    <script>
        const standardImages = <?= json_encode($standardImages) ?>;
        const superiorImages = <?= json_encode($superiorImages) ?>;
        const honeymoonImages = <?= json_encode($honeymoonImages) ?>;
        const diningImages = <?= json_encode($diningImages) ?>;
        const scubadivingImages = <?= json_encode($scubadivingImages) ?>;
        const cinemaImages = <?= json_encode($cinemaImages) ?>;
        const honeymoonerImages = <?= json_encode($honeymoonerImages) ?>;
    </script>
    <script src="script.js"></script>
</body>

</html>