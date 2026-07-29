<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="shortcut icon" type="image/x-icon" href="assets/images/header_logo.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>


<!-- ===================== HEADER (include this on every page) ===================== -->
<header id="site-header" class="main-header">
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <i class="fa-regular fa-clock"></i>
                <span>Mon - Sat 10.00 AM - 8.00 PM</span>
            </div>
            <div class="topbar-right">
                <div class="topbar-contact">
                    <span><i class="fa-regular fa-envelope"></i> insuraa@gmail.com</span>
                    <span><i class="fa-solid fa-phone"></i> +91 9274789008</span>
                </div>
                <div class="topbar-social">
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo"><img src="assets/images/header_logo.png" alt=""></a>

            <ul class="nav-links" id="navLinks">
                <li class="mobile-logo-wrap">
                    <a href="index.php" class="mobile-logo"><img src="assets/images/header_logo.png"
                            alt="Insuraa Logo"></a>
                </li>
                <li><a href="index.php" class="<?php echo ($currentPage == 'index.php' || $currentPage == '') ? 'active' : ''; ?>">Home</a></li>
                <li class="has-dropdown">
                    <a href="#services">Our Services <i class="fa-solid fa-chevron-down"
                            style="font-size:11px;"></i></a>
                    <div class="dropdown">
                        <a href="#services">Insurance Management</a>
                        <a href="#services">Investment Management</a>
                        <a href="#services">Loan Management</a>
                    </div>
                </li>
                <li><a href="about_us.php" class="<?php echo ($currentPage == 'about_us.php') ? 'active' : ''; ?>">About Us</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="career.php" class="<?php echo ($currentPage == 'career.php') ? 'active' : ''; ?>">Career</a></li>
                <li><a href="blog.php"  class="<?php echo ($currentPage == 'blog.php') ? 'active' : ''; ?>">Blogs</a></li>
                <li><a href="awards.php" class="<?php echo ($currentPage == 'awards.php') ? 'active' : ''; ?>">Awards</a></li>
                <li><a href="testimonials.php" class="<?php echo ($currentPage == 'testimonials.php') ? 'active' : ''; ?>">Testimonials</a></li>
                <li class="mobile-login">
                    <a href="#login" class="btn-login">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
                    </a>
                </li>
            </ul>

            <div class="nav-actions">
                <a href="#login" class="btn-login"><i class="fa-solid fa-arrow-right-to-bracket"></i> Login</a>
            </div>

            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>
</header>

<script>
    // Mobile menu toggle and dropdown handling
    (function () {
        var navToggle = document.getElementById("navToggle");
        var navLinks = document.getElementById("navLinks");
        var dropdownParent = document.querySelector(".has-dropdown");

        function updateToggleIcon() {
            if (navToggle) {
                var icon = navToggle.querySelector("i");
                if (icon) {
                    if (navLinks.classList.contains("open")) {
                        icon.classList.remove("fa-bars");
                        icon.classList.add("fa-xmark");
                    } else {
                        icon.classList.remove("fa-xmark");
                        icon.classList.add("fa-bars");
                    }
                }
            }
        }

        if (navToggle && navLinks) {
            // Toggle Mobile Menu
            navToggle.addEventListener("click", function (e) {
                e.stopPropagation();
                navLinks.classList.toggle("open");
                updateToggleIcon();
            });

            // Close when clicking outside
            document.addEventListener("click", function (e) {
                if (navLinks.classList.contains("open") && !navLinks.contains(e.target) && !navToggle.contains(e.target)) {
                    navLinks.classList.remove("open");
                    updateToggleIcon();
                    if (dropdownParent) {
                        dropdownParent.classList.remove("active-dropdown");
                    }
                }
            });

            // Close menu when a link is clicked
            navLinks.querySelectorAll("a").forEach(function (link) {
                // If it's not the dropdown parent link, close drawer on click
                if (!link.parentElement.classList.contains("has-dropdown")) {
                    link.addEventListener("click", function () {
                        navLinks.classList.remove("open");
                        updateToggleIcon();
                    });
                }
            });

            // Mobile Dropdown
            if (dropdownParent) {
                var dropdownLink = dropdownParent.querySelector("a");
                var dropdownMenu = dropdownParent.querySelector(".dropdown");

                // Close drawer when a sublink is clicked
                dropdownMenu.querySelectorAll("a").forEach(function (subLink) {
                    subLink.addEventListener("click", function () {
                        navLinks.classList.remove("open");
                        updateToggleIcon();
                    });
                });

                dropdownLink.addEventListener("click", function (e) {
                    if (window.innerWidth <= 980) {
                        e.preventDefault();
                        e.stopPropagation();
                        dropdownParent.classList.toggle("active-dropdown");
                    }
                });
            }
        }
    })();
</script>