<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookworm Library</title>
    <link rel="icon" type="image/png" href="Images/BookwormLibrary.png">
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body>

    <?php

    $basePath = "";
    include __DIR__ . "/Includes/header.php";

    ?>

    <main>

        <section class="welcome">
            <h2 class="h2-left">Welcome to Bookworm Library!</h2>

            <div class="content-row">

                <div class="left-image">
                    <img src="Images/Library1.jpg" alt="Bookworm Library reading area">
                </div>

                <div class="text-container">
                    <p>
                        Discover your next favourite book at Bookworm Library!
                        Explore our collection, reserve books and become part of
                        our reading community.
                    </p>
                    <br>
                    <p>
                        There are many book clubs in our facility dedicated to different genres,
                        all of which would be delighted to have you join them!
                    </p>
                </div>

            </div>
        </section>

        <section class="about">
            <h2 class="h2-right">About Bookworm Library</h2>

            <div class="content-row">

                <div class="text-container">
                    <p>
                        Bookworm Library was founded by our town on February
                        7th of 2007 and has been a pillar of the local community
                        for almost 20 years. Celebrate with us our anniversary
                        event taking place in Bookworm Library on the 7th of February 2027!
                    </p>
                    <br>
                    <p>
                        Our library provides a welcoming space for readers of all
                        ages! We offer a diverse collection of books and resources
                        to support learning, creativity and community engagement.
                    </p>
                </div>

                <div class="right-image">
                    <img src="Images/Library2.jpg" alt="Bookworm Library lecture hall">
                </div>
            </div>
        </section>

        <section class="location">
            <h2>Find Us</h2>
            <div id="map"></div>
        </section>

    </main>

    <?php include __DIR__ . "/Includes/footer.php"; ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="JS/map.js"></script>
    
</body>
</html>