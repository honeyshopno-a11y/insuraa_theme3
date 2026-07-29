<?php
/* awards.php — Insuraa Awards & Recognition page */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awards &amp; Recognition | Insuraa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- ===================== AWARDS HERO ===================== -->
    <section class="awards-hero">
        <div class="container">
            <div>
                <h1>Awards &amp; Recognition</h1>
                <div class="divider"></div>
                <p>Honoring our commitment to excellence, innovation, and trust in the insurance industry.</p>
            </div>
            <div class="trophy-art">
                <img src="assets/images/awards/trophy-hero.png" alt="Excellence trophy with laurel wreaths">
            </div>
        </div>
    </section>

    <!-- ===================== AWARDS & ACHIEVEMENTS ===================== -->
    <section class="awards-section">
        <div class="container">
            <div class="awards-section-head">
                <h2>Our Awards &amp; Achievements</h2>
                <p>Milestones that inspire us to keep delivering the best.</p>
            </div>

            <div class="awards-grid">
                <div class="award-card">
                    <div class="art"><img src="assets/images/awards/award1.png"
                            alt="Team celebrating the Excellence in Service award"></div>
                    <h3>Excellence in Service</h3>
                    <p>Recognized for outstanding customer service and client satisfaction.</p>
                    <a href="#" class="view-details">View Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="award-card">
                    <div class="art"><img src="assets/images/awards/award2.jpg"
                            alt="Team celebrating the Industry Leadership award"></div>
                    <h3>Industry Leadership Award</h3>
                    <p>Awarded for our leadership and innovation in the insurance industry.</p>
                    <a href="#" class="view-details">View Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="award-card">
                    <div class="art"><img src="assets/images/awards/award3.png" alt="Team celebrating the Trusted Brand award">
                    </div>
                    <h3>Trusted Brand Award</h3>
                    <p>Honored for being one of the most trusted insurance platforms.</p>
                    <a href="#" class="view-details">View Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="award-card">
                    <div class="art"><img src="assets/images/awards/award1.png"
                            alt="Team celebrating the Emerging Company award"></div>
                    <h3>Emerging Company Award</h3>
                    <p>Recognized as an emerging company with exceptional growth potential.</p>
                    <a href="#" class="view-details">View Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>

</html>