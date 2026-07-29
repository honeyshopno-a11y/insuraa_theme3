<?php
/* about.php — Insuraa About Us page */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Insuraa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- ===================== ABOUT HERO ===================== -->
    <section class="about-hero">
        <div class="container">
            <div>
                <h1>About<br><span class="accent">Insuraa</span></h1>
                <div class="divider"></div>
                <p>Empowering people with smart insurance solutions and trusted support to build a secure future.</p>
            </div>
            <div>
                <img src="assets/images/about-us.png" alt="Insuraa team holding a protection shield">
            </div>
        </div>
    </section>

    <!-- ===================== WHO WE ARE ===================== -->
    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="whoweare-card">
                <div class="whoweare-grid">
                    <img src="assets/images/about.png" alt="Growth and investment illustration">
                    <div>
                        <p class="eyebrow">Who We Are</p>
                        <h2>About <span style="color:var(--secondary);">Insuraa.</span></h2>
                        <p>Insuraa is a modern insurance platform dedicated to helping you safeguard your future. With a
                            customer-first philosophy, we offer insurance solutions backed by industry-leading
                            providers.</p>
                        <p>We focus on clarity, competitive pricing, and personalized support so you always feel
                            informed and confident in your choices.</p>
                        <p>At Insuraa, we don't just provide insurance — we build long-lasting relationships.</p>
                        <p>Our mission is to make insurance easy, reliable, and accessible for everyone. We combine
                            innovative technology with personalized service to help customers understand, compare, and
                            choose the best insurance plans available.</p>
                        <p>Whether it's health, life, auto, or business insurance, Insuraa stands with you — protecting
                            your today and securing your tomorrow.</p>
                    </div>
                </div>

                <!-- ===================== MISSION / VISION / VALUE ===================== -->
                <div class="mvv-grid">
                    <div class="mvv-item">
                        <div class="ico"><i class="fa-solid fa-bullseye"></i></div>
                        <h3>MISSION</h3>
                        <p>To deliver worldwide 1,00,000+ satisfied client services till July 2025.</p>
                    </div>
                    <div class="mvv-item">
                        <div class="ico"><i class="fa-regular fa-eye"></i></div>
                        <h3>VISION</h3>
                        <p>To become one of the most trusted and professional consultancy company in the world.</p>
                    </div>
                    <div class="mvv-item">
                        <div class="ico"><i class="fa-solid fa-gem"></i></div>
                        <h3>VALUE</h3>
                        <p>We are committed to transforming how individuals and businesses access insurance solutions
                            with transparency, simplicity, and trust.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== STAT STRIP ===================== -->
    <div class="container">
        <div class="stat-strip">
            <div>
                <div class="ico"><i class="fa-solid fa-user"></i></div>
                <div class="num">5000+</div>
                <div class="label">Happy Clients</div>
            </div>
            <div>
                <div class="ico"><i class="fa-solid fa-handshake"></i></div>
                <div class="num">20+</div>
                <div class="label">Insurance Partners</div>
            </div>
            <div>
                <div class="ico"><i class="fa-solid fa-file-lines"></i></div>
                <div class="num">10K+</div>
                <div class="label">Policies Managed</div>
            </div>
            <div>
                <div class="ico"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="num">99.9%</div>
                <div class="label">Claim Support Rate</div>
            </div>
            <div>
                <div class="ico"><i class="fa-solid fa-headset"></i></div>
                <div class="num">24/7</div>
                <div class="label">Support</div>
            </div>
        </div>
    </div>

    <!-- ===================== MEET OUR TEAM ===================== -->
    <section class="section">
        <div class="container">
            <div class="team-wrap">
                <div>
                    <p class="eyebrow">Meet Our Team</p>
                    <h2 style="font-size:28px;">The People Behind <span style="color:var(--secondary);">Insuraa</span>
                    </h2>
                    <p style="color:var(--muted);font-size:14.5px;margin:14px 0 22px;">Our dedicated team of experts
                        works every day to make insurance simple, reliable, and accessible for all.</p>
                    <a href="#" class="btn btn-primary">Join Our Team <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="team-grid">
                    <div class="team-card">
                        <div class="avatar"><img src="assets/images/testi.png"
                                alt="Hardik Patel"></div>
                        <div class="name-row">
                            <div>
                                <h4>Hardik Patel</h4>
                                <div class="role">Founder &amp; CEO</div>
                            </div>
                            <a href="#" class="li-badge" aria-label="LinkedIn"><i
                                    class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="team-card">
                        <div class="avatar"><img src="assets/images/testi.png"
                                alt="Kruti Shah"></div>
                        <div class="name-row">
                            <div>
                                <h4>Kruti Shah</h4>
                                <div class="role">COO</div>
                            </div>
                            <a href="#" class="li-badge" aria-label="LinkedIn"><i
                                    class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="team-card">
                        <div class="avatar"><img src="assets/images/testi.png"
                                alt="Deven Parekh"></div>
                        <div class="name-row">
                            <div>
                                <h4>Deven Parekh</h4>
                                <div class="role">CTO</div>
                            </div>
                            <a href="#" class="li-badge" aria-label="LinkedIn"><i
                                    class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== CTA BANNER ===================== -->
    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="cta-banner">
                <img src="assets/images/family-umbrella.png" alt="Family protected under an umbrella">
                <div>
                    <h3>We're Here To Protect What Matters Most</h3>
                    <p>Get the right insurance plan for your family, health, business and future.</p>
                </div>
                <a href="#" class="btn btn-outline">Explore Plans <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>

</html>