<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs | Insuraa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <!-- ============ HERO ============ -->
    <header class="blog-hero">
        <div class="container">
            <div class="blog-hero-text">
                <h1>Blogs</h1>
                <span class="blog-hero-underline"></span>
                <p>Insights, tips, and expert advice to help you make smarter financial decisions.</p>
            </div>
            <div class="blog-hero-art">
                <!-- <svg viewBox="0 0 420 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="330" cy="70" r="70" fill="var(--primary)" opacity="0.05" />
                    
                    <rect x="40" y="150" width="60" height="55" rx="8" fill="var(--primary)" />
                    <path d="M100 160 h14 a14 14 0 0 1 0 28 h-14" fill="none" stroke="var(--primary)"
                        stroke-width="8" />
                   
                    <rect x="150" y="30" width="200" height="150" rx="10" fill="var(--primary)" />
                    <rect x="164" y="44" width="172" height="122" rx="4" fill="var(--white)" />
                    <rect x="120" y="180" width="280" height="14" rx="4" fill="var(--primary)" />
                    <text x="180" y="70" font-family="Poppins, sans-serif" font-size="20" font-weight="800"
                        fill="var(--primary)">BLOG</text>
                    <rect x="180" y="82" width="70" height="46" rx="4" fill="var(--bg-soft)" />
                    <circle cx="196" cy="96" r="7" fill="var(--secondary)" />
                    <path d="M182 122 l20 -18 l14 12 l16 -20 l16 26 z" fill="var(--secondary)" opacity="0.7" />
                    <rect x="260" y="86" width="60" height="7" rx="3" fill="var(--line)" />
                    <rect x="260" y="100" width="60" height="7" rx="3" fill="var(--line)" />
                    <rect x="260" y="114" width="45" height="7" rx="3" fill="var(--line)" />
                    <rect x="180" y="138" width="140" height="7" rx="3" fill="var(--line)" />
                    <rect x="180" y="152" width="100" height="7" rx="3" fill="var(--line)" />
                    
                    <rect x="118" y="60" width="52" height="36" rx="10" fill="var(--secondary)" />
                    <path d="M132 96 l-8 14 l16 -8 z" fill="var(--secondary)" />
                    <circle cx="132" cy="78" r="3.5" fill="var(--white)" />
                    <circle cx="144" cy="78" r="3.5" fill="var(--white)" />
                    <circle cx="156" cy="78" r="3.5" fill="var(--white)" />
                   
                    <rect x="362" y="40" width="10" height="110" rx="5" fill="var(--secondary)"
                        transform="rotate(18 367 95)" />
                    
                    <rect x="380" y="165" width="36" height="32" rx="5" fill="var(--primary)" />
                    <path d="M398 165 q-20 -12 -24 -38 q24 4 28 24 z" fill="var(--secondary)" />
                    <path d="M398 165 q20 -16 22 -44 q-26 6 -28 28 z" fill="var(--secondary)" opacity="0.75" />
                </svg> -->

                <img src="assets/images/blog/blog-hero.png" alt="">
            </div>
        </div>
    </header>

    <!-- ============ FILTER BAR ============ -->
    <nav class="blog-filter-bar">
        <div class="blog-filters">
            <button class="blog-filter-pill active" type="button">
                <span class="label-text">All</span>
            </button>
            <button class="blog-filter-pill" type="button">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.6"
                        stroke-linejoin="round" />
                </svg>
                <span class="label-text">Insurance</span>
            </button>
            <button class="blog-filter-pill" type="button">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M4 19V9M10 19V5M16 19v-7M22 19h-1" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" />
                </svg>
                <span class="label-text">Investment</span>
            </button>
            <button class="blog-filter-pill" type="button">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="1.6" />
                    <path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                </svg>
                <span class="label-text">Financial Planning</span>
            </button>
            <button class="blog-filter-pill" type="button">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="7" cy="7" r="3" stroke="currentColor" stroke-width="1.6" />
                    <circle cx="17" cy="17" r="3" stroke="currentColor" stroke-width="1.6" />
                    <path d="M19 5L5 19" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                </svg>
                <span class="label-text">Tax Saving</span>
            </button>
            <button class="blog-filter-pill" type="button">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 8-3 8h18s-3-1-3-8" stroke="currentColor" stroke-width="1.6"
                        stroke-linejoin="round" />
                    <path d="M10.5 21a1.5 1.5 0 0 0 3 0" stroke="currentColor" stroke-width="1.6" />
                </svg>
                <span class="label-text">News &amp; Updates</span>
            </button>
        </div>
        <div class="blog-search">
            <input type="text" placeholder="Search blogs...">
            <svg viewBox="0 0 24 24" fill="none">
                <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8" />
                <path d="M21 21l-4.3-4.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </div>
    </nav>

    <!-- ============ BLOG GRID ============ -->
    <main class="blog-list-section">
        <div class="blog-list-grid">

            <!-- 1 -->
            <article class="blog-post-card" data-category="Investment">
                <div class="blog-post-thumb">
                    

                    <img src="assets/images/blog/blog1.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Investment</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Sep 01, 2025
                        </span>
                    </div>
                    <h3>Stock Market: Create Wealth Through Smart Investing</h3>
                    <p>Understand the basics of stock market investing and how to build wealth for your long-term
                        financial goals.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">RM</span><span>By Raj Mehta</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 2 -->
            <article class="blog-post-card" data-category="Investment">
                <div class="blog-post-thumb">
                    
                    <img src="assets/images/blog/blog1.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Investment</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Apr 12, 2025
                        </span>
                    </div>
                    <h3>IPO (Initial Public Offering): Invest in Tomorrow</h3>
                    <p>Learn how IPOs work, their benefits and risks, and how to evaluate a company before investing.
                    </p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">PS</span><span>By Priya Shah</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 3 -->
            <article class="blog-post-card" data-category="Investment Financial Planning Tax Saving">
                <div class="blog-post-thumb">
                   
                    <img src="assets/images/blog/blog2.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Retirement</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Dec 26, 2024
                        </span>
                    </div>
                    <h3>NPS (National Pension Scheme): Secure Your Retirement</h3>
                    <p>Explore the benefits of NPS and how it helps you build a corpus for a financially secure
                        retirement.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">AP</span><span>By Amit Patel</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 4 -->
            <article class="blog-post-card" data-category="Investment">
                <div class="blog-post-thumb">
                   
                    <img src="assets/images/blog/blog3.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Mutual Funds</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Mar 01, 2024
                        </span>
                    </div>
                    <h3>Mutual Funds: Diversify and Grow Your Wealth</h3>
                    <p>Discover how mutual funds can help you diversify investments and grow wealth with professional
                        management.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">ND</span><span>By Neha Desai</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 5 -->
            <article class="blog-post-card" data-category="Financial Planning">
                <div class="blog-post-thumb">
                    
                    <img src="assets/images/blog/blog1.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Financial Planning</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Jan 01, 2023
                        </span>
                    </div>
                    <h3>Retirement Planning: Secure Your Future Today</h3>
                    <p>Start planning early for a stress-free retirement with the right strategies and investment
                        choices.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">RM</span><span>By Raj Mehta</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 6 -->
            <article class="blog-post-card" data-category="Investment">
                <div class="blog-post-thumb">
                   
                     <img src="assets/images/blog/blog2.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">SIP</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Apr 15, 2025
                        </span>
                    </div>
                    <h3>Child SIP: Invest in Your Child's Bright Future</h3>
                    <p>SIP is a powerful way to save for your child's education, dreams, and a secure future.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">PS</span><span>By Priya Shah</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 7 -->
            <article class="blog-post-card" data-category="Insurance">
                <div class="blog-post-thumb">
                    
                     <img src="assets/images/blog/blog3.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Insurance</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Jan 01, 2025
                        </span>
                    </div>
                    <h3>Personal Accident Policy: Protect What Matters Most</h3>
                    <p>Learn how a personal accident policy provides financial protection for you and your family in
                        unexpected situations.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">AP</span><span>By Amit Patel</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 8 -->
            <article class="blog-post-card" data-category="Insurance">
                <div class="blog-post-thumb">
                     <img src="assets/images/blog/blog1.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Insurance</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Feb 28, 2025
                        </span>
                    </div>
                    <h3>Bike Insurance: Essential Cover for Every Rider</h3>
                    <p>Stay protected on the road. Learn about bike insurance types, benefits, and why it's important.
                    </p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">ND</span><span>By Neha Desai</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

            <!-- 9 -->
            <article class="blog-post-card" data-category="Insurance">
                <div class="blog-post-thumb">
                     <img src="assets/images/blog/blog2.jpg" alt="">
                </div>
                <div class="blog-post-body">
                    <div class="blog-post-meta">
                        <span class="blog-post-tag">Insurance</span>
                        <span class="blog-post-date">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor"
                                    stroke-width="1.6" />
                                <path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6"
                                    stroke-linecap="round" />
                            </svg>
                            Dec 01, 2024
                        </span>
                    </div>
                    <h3>Business Insurance: Safeguard Your Business</h3>
                    <p>Protect your business from risks and uncertainties with the right insurance solutions.</p>
                    <div class="blog-post-footer">
                        <div class="blog-post-author"><span class="avatar">RM</span><span>By Raj Mehta</span></div>
                        <a href="#" class="blog-read-more">Read More <svg viewBox="0 0 24 24" fill="none">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></a>
                    </div>
                </div>
            </article>

        </div>

        <!-- pagination -->
        <!-- <div class="blog-pagination">
            <button class="blog-page-btn" aria-label="Previous page">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
            <button class="blog-page-btn active">1</button>
            <button class="blog-page-btn">2</button>
            <button class="blog-page-btn">3</button>
            <span class="blog-page-btn dots">...</span>
            <button class="blog-page-btn">8</button>
            <button class="blog-page-btn" aria-label="Next page">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div> -->
    </main>

    <!-- ============ NEWSLETTER ============ -->
    <section class="blog-newsletter">
        <div class="blog-newsletter-inner">
            <div class="blog-newsletter-left">
                <svg class="blog-newsletter-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                    <rect x="6" y="16" width="46" height="34" rx="5" fill="var(--primary)" />
                    <path d="M6 20 L29 38 L52 20" fill="none" stroke="var(--white)" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="52" cy="14" r="9" fill="var(--secondary)" />
                    <path d="M48 14 l3 3 l6 -7" fill="none" stroke="var(--white)" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="blog-newsletter-text">
                    <h3>Stay Ahead with Financial Insights</h3>
                    <p>Subscribe to our newsletter and get the latest blogs and updates straight to your inbox.</p>
                </div>
            </div>
            <form class="blog-newsletter-form">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">
                    Subscribe
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
            </form>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        // filter pill toggle and search filtering logic
        (function() {
            var searchInput = document.querySelector('.blog-search input');
            var filterPills = document.querySelectorAll('.blog-filter-pill');
            var posts = document.querySelectorAll('.blog-post-card');

            function filterPosts() {
                var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
                var activePill = document.querySelector('.blog-filter-pill.active');
                var category = activePill ? activePill.querySelector('.label-text').textContent.trim() : 'All';

                posts.forEach(function(post) {
                    var title = post.querySelector('h3') ? post.querySelector('h3').textContent.toLowerCase() : '';
                    var desc = post.querySelector('p') ? post.querySelector('p').textContent.toLowerCase() : '';
                    var tag = post.querySelector('.blog-post-tag') ? post.querySelector('.blog-post-tag').textContent.toLowerCase() : '';
                    var postCategories = (post.getAttribute('data-category') || '').toLowerCase().split(' ');

                    var matchesSearch = title.includes(query) || desc.includes(query) || tag.includes(query);
                    var matchesCategory = (category.toLowerCase() === 'all') || postCategories.includes(category.toLowerCase());

                    if (matchesSearch && matchesCategory) {
                        post.style.display = '';
                    } else {
                        post.style.display = 'none';
                    }
                });
            }

            // Search box listener
            if (searchInput) {
                searchInput.addEventListener('input', filterPosts);
            }

            // Filter pills listener
            filterPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    filterPills.forEach(p => p.classList.remove('active'));
                    pill.classList.add('active');
                    filterPosts();
                });
            });
        })();
        // pagination toggle
        document.querySelectorAll('.blog-page-btn:not(.dots)').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!/^\d+$/.test(btn.textContent.trim())) return;
                document.querySelectorAll('.blog-page-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    </script>

</body>

</html>