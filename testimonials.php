<?php
/* testimonials.php — Insuraa Testimonials page */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials | Insuraa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- ===================== TESTIMONIALS HERO ===================== -->
    <section class="testi-hero">
        <div class="container">
            <div>
                <h1>What Our <span class="accent">Clients</span> Say</h1>
                <div class="divider"></div>
                <p>Real stories from real people who trust Insuraa for their insurance and financial needs.</p>
            </div>
            <div class="art">
                <img src="assets/images/testimonials/testimonial-hero.png" alt="Client review chat bubbles with star ratings">
            </div>
        </div>
    </section>

    <!-- ===================== TESTIMONIALS SLIDER ===================== -->
    <section class="testi-section">
        <div class="container">
            <div class="testi-slider-wrap">
                <button class="testi-arrow prev" id="testiPrev" aria-label="Previous testimonials">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="testi-track" id="testiTrack">

                    <div class="testi-card">
                        <div class="top-row">
                            <span class="quote-mark">&ldquo;</span>
                            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i></span>
                        </div>
                        <p class="review">Insuraa has been instrumental in helping us secure our family's future. Their
                            team is knowledgeable, responsive, and truly cares about their clients. Highly recommended!
                        </p>
                        <hr class="divider-line">
                        <div class="person">
                            <img src="assets/images/testi.png" alt="Ravi Patel">
                            <div>
                                <h4>Ravi Patel</h4>
                                <div class="role">Business Owner</div>
                            </div>
                            <span class="date"><i class="fa-regular fa-calendar"></i> May 5, 2025</span>
                        </div>
                    </div>

                    <div class="testi-card">
                        <div class="top-row">
                            <span class="quote-mark">&ldquo;</span>
                            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i></span>
                        </div>
                        <p class="review">The investment guidance I received from Insuraa has helped me plan better for
                            retirement. Transparent advice, great service, and no hidden surprises.</p>
                        <hr class="divider-line">
                        <div class="person">
                            <img src="assets/images/testi.png" alt="Neha Desai">
                            <div>
                                <h4>Neha Desai</h4>
                                <div class="role">Software Engineer</div>
                            </div>
                            <span class="date"><i class="fa-regular fa-calendar"></i> Apr 18, 2025</span>
                        </div>
                    </div>

                    <div class="testi-card">
                        <div class="top-row">
                            <span class="quote-mark">&ldquo;</span>
                            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i></span>
                        </div>
                        <p class="review">From health insurance to vehicle insurance, Insuraa makes everything simple
                            and hassle-free. Their support team is always there when you need them.</p>
                        <hr class="divider-line">
                        <div class="person">
                            <img src="assets/images/testi.png" alt="Amit Shah">
                            <div>
                                <h4>Amit Shah</h4>
                                <div class="role">Marketing Manager</div>
                            </div>
                            <span class="date"><i class="fa-regular fa-calendar"></i> Mar 22, 2025</span>
                        </div>
                    </div>

                    <!-- extra testimonials so the slider actually has somewhere to slide to -->
                    <div class="testi-card">
                        <div class="top-row">
                            <span class="quote-mark">&ldquo;</span>
                            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-regular fa-star empty"></i></span>
                        </div>
                        <p class="review">Renewing my policy used to be a hassle — with Insuraa it took less than five
                            minutes. Clear reminders and zero paperwork chase.</p>
                        <hr class="divider-line">
                        <div class="person">
                            <img src="assets/images/testi.png" alt="Priya Mehta">
                            <div>
                                <h4>Priya Mehta</h4>
                                <div class="role">Homemaker</div>
                            </div>
                            <span class="date"><i class="fa-regular fa-calendar"></i> Feb 10, 2025</span>
                        </div>
                    </div>

                    <div class="testi-card">
                        <div class="top-row">
                            <span class="quote-mark">&ldquo;</span>
                            <span class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                    class="fa-solid fa-star"></i></span>
                        </div>
                        <p class="review">Our business loan was approved faster than expected. The Insuraa team
                            explained every clause so there were no surprises later.</p>
                        <hr class="divider-line">
                        <div class="person">
                            <img src="assets/images/testi.png" alt="Karan Joshi">
                            <div>
                                <h4>Karan Joshi</h4>
                                <div class="role">Restaurant Owner</div>
                            </div>
                            <span class="date"><i class="fa-regular fa-calendar"></i> Jan 28, 2025</span>
                        </div>
                    </div>

                </div>

                <button class="testi-arrow next" id="testiNext" aria-label="Next testimonials">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

            <!-- ===================== STAT STRIP ===================== -->
            <div class="testi-stats">
                <div class="stat-item">
                    <div class="ico"><i class="fa-solid fa-user-group"></i></div>
                    <div>
                        <div class="num">5000+</div>
                        <div class="label">Happy Clients</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="ico"><i class="fa-regular fa-comment-dots"></i></div>
                    <div>
                        <div class="num">98%</div>
                        <div class="label">Client Satisfaction</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="ico"><i class="fa-solid fa-award"></i></div>
                    <div>
                        <div class="num">4.9/5</div>
                        <div class="label">Average Rating</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="ico"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <div class="num">10+</div>
                        <div class="label">Years of Trust</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        (function () {
            var track = document.getElementById('testiTrack');
            var prev = document.getElementById('testiPrev');
            var next = document.getElementById('testiNext');
            if (!track || !prev || !next) return;

            function step() {
                var card = track.querySelector('.testi-card');
                if (!card) return track.clientWidth;
                var style = getComputedStyle(track);
                var gap = parseFloat(style.columnGap || style.gap || 24);
                return card.getBoundingClientRect().width + gap;
            }

            function maxScroll() {
                return track.scrollWidth - track.clientWidth;
            }

            function goNext() {
                // if we're at (or past) the end, loop back to the start
                if (track.scrollLeft >= maxScroll() - 2) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: step(), behavior: 'smooth' });
                }
            }

            function goPrev() {
                if (track.scrollLeft <= 2) {
                    track.scrollTo({ left: maxScroll(), behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: -step(), behavior: 'smooth' });
                }
            }

            next.addEventListener('click', function () { goNext(); restartAutoplay(); });
            prev.addEventListener('click', function () { goPrev(); restartAutoplay(); });

            // ---------------- Autoplay ----------------
            var AUTOPLAY_DELAY = 2000; // ms between auto-slides
            var autoplayTimer = null;

            function startAutoplay() {
                stopAutoplay();
                autoplayTimer = setInterval(goNext, AUTOPLAY_DELAY);
            }
            function stopAutoplay() {
                if (autoplayTimer) { clearInterval(autoplayTimer); autoplayTimer = null; }
            }
            function restartAutoplay() {
                startAutoplay();
            }

            // pause while the user is interacting, resume after they leave/finish
            track.addEventListener('mouseenter', stopAutoplay);
            track.addEventListener('mouseleave', startAutoplay);
            track.addEventListener('touchstart', stopAutoplay, { passive: true });
            track.addEventListener('touchend', startAutoplay, { passive: true });

            startAutoplay();
        })();
    </script>

</body>

</html>