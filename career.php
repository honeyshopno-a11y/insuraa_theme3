<?php
/* about.php — Insuraa About Us page */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career | Insuraa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <!-- HERO -->
    <header class="career-hero">
        <div class="container">
            <div class="career-hero-text">
                <h1>Build Your Career<br>with <span>Insuraa</span></h1>
                <span class="career-underline"></span>
                <p>Join a team that's passionate about protecting tomorrows and empowering people today.</p>
            </div>
            <div class="career-hero-art">
                <svg viewBox="0 0 420 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                   
                    <rect x="10" y="60" width="140" height="180" rx="10" fill="#ffffff" opacity="0.18" />
                    <rect x="270" y="70" width="140" height="180" rx="10" fill="#ffffff" opacity="0.18" />
                    <circle cx="80" cy="120" r="26" fill="#ffffff" opacity="0.28" />
                    <circle cx="340" cy="130" r="26" fill="#ffffff" opacity="0.28" />
                    <rect x="45" y="155" width="70" height="8" rx="4" fill="#ffffff" opacity="0.28" />
                    <rect x="45" y="172" width="50" height="8" rx="4" fill="#ffffff" opacity="0.28" />
                    <rect x="305" y="165" width="70" height="8" rx="4" fill="#ffffff" opacity="0.28" />
                    <rect x="305" y="182" width="50" height="8" rx="4" fill="#ffffff" opacity="0.28" />

                    
                    <rect x="120" y="20" width="180" height="240" rx="14" fill="#ffffff" />
                    <circle cx="210" cy="90" r="36" fill="none" stroke="#4da3ff" stroke-width="6" />
                    <circle cx="210" cy="80" r="12" fill="#0e2b61" />
                    <path d="M190 108 q20 -18 40 0" fill="#0e2b61" />
                    <rect x="150" y="140" width="120" height="8" rx="4" fill="#dbe4f3" />
                    <rect x="150" y="158" width="100" height="8" rx="4" fill="#dbe4f3" />
                    <rect x="150" y="176" width="110" height="8" rx="4" fill="#dbe4f3" />
                    <rect x="150" y="194" width="70" height="8" rx="4" fill="#dbe4f3" />
                    <path d="M150 215 l8 8 l16 -16" stroke="#2ecc71" stroke-width="4" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M180 218 l8 8 l16 -16" stroke="#2ecc71" stroke-width="4" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" />

                    
                    <circle cx="235" cy="70" r="34" fill="none" stroke="#4da3ff" stroke-width="7" />
                    <line x1="259" y1="94" x2="285" y2="120" stroke="#0e2b61" stroke-width="9" stroke-linecap="round" />
                    <path d="M220 60 l6 14 l14 4 l-14 4 l-6 14 l-6 -14 l-14 -4 l14 -4 z" fill="#ffb020" />

                    
                    <rect x="300" y="190" width="90" height="60" rx="8" fill="#0e2b61" />
                    <rect x="325" y="176" width="40" height="18" rx="6" fill="none" stroke="#0e2b61" stroke-width="6" />
                    <rect x="300" y="205" width="90" height="10" fill="#12336f" />

                    
                    <rect x="35" y="230" width="34" height="30" rx="4" fill="#4da3ff" />
                    <path d="M52 230 q-18 -10 -22 -34 q22 4 26 22 z" fill="#2ecc71" />
                    <path d="M52 230 q18 -14 20 -40 q-24 6 -26 26 z" fill="#25b566" />
                    <path d="M52 230 q-2 -18 2 -30" stroke="#1e9c56" stroke-width="4" fill="none" />
                </svg>
           
                <!-- <img src="assets/images/career.png" alt=""> -->
           
            </div>
        </div>
    </header>

    <!-- FEATURE STRIP -->
    <section class="career-features">
        <div class="career-features-inner">
            <div class="career-feature">
                <div class="career-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="8" cy="8" r="3" stroke="currentColor" stroke-width="1.6" />
                        <circle cx="17" cy="9" r="2.4" stroke="currentColor" stroke-width="1.6" />
                        <path d="M3 19c0-3 2.5-5 5-5s5 2 5 5" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                        <path d="M14.5 15c2 .2 4 1.6 4 4" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                    </svg>
                </div>
                <div class="career-feature-text">
                    <h3>Great Work Culture</h3>
                    <p>Collaborative, inclusive and people-first environment.</p>
                </div>
            </div>
            <div class="career-feature">
                <div class="career-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 14a8 8 0 1 1 16 0" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                        <path d="M12 14V8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M9 8h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="career-feature-text">
                    <h3>Growth Opportunities</h3>
                    <p>Learn, grow and build your career with us.</p>
                </div>
            </div>
            <div class="career-feature">
                <div class="career-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="9" cy="7" r="3" stroke="currentColor" stroke-width="1.6" />
                        <circle cx="16" cy="7" r="2.4" stroke="currentColor" stroke-width="1.6" />
                        <path d="M4 18c0-2.6 2.2-4.6 5-4.6s5 2 5 4.6" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                        <path d="M14 13.6c1.8.3 3.4 1.8 3.4 4.4" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                    </svg>
                </div>
                <div class="career-feature-text">
                    <h3>Competitive Rewards</h3>
                    <p>We value your skills and your contribution.</p>
                </div>
            </div>
            <div class="career-feature">
                <div class="career-feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6" />
                        <path d="M5 19c0-3.5 3-6 7-6s7 2.5 7 6" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" />
                    </svg>
                </div>
                <div class="career-feature-text">
                    <h3>Make an Impact</h3>
                    <p>Help thousands of people secure their future.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FORM SECTION -->
    <main class="apply-section">
        <h2 class="apply-title">Apply For Your Dream Role</h2>
        <p class="apply-subtitle">Fill in the details below and our team will get in touch with you.</p>

        <form class="application-card" >
            <div class="grid-2">

                <div class="field">
                    <label for="firstName">First name<span class="req">*</span></label>
                    <div class="input-icon">
                        <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6" />
                            <path d="M5 19c0-3.5 3-6 7-6s7 2.5 7 6" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="lastName">Last name<span class="req">*</span></label>
                    <div class="input-icon">
                        <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6" />
                            <path d="M5 19c0-3.5 3-6 7-6s7 2.5 7 6" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="email">Email<span class="req">*</span></label>
                    <div class="input-icon">
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6" />
                            <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="number">Number<span class="req">*</span></label>
                    <div class="input-icon">
                        <input type="tel" id="number" name="number" placeholder="Enter your mobile number" required>
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L15 12l5 2v3a2 2 0 0 1-2 2C10.5 19 5 13.5 5 6a2 2 0 0 1 1-3z"
                                stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="gender">Gender<span class="req">*</span></label>
                    <div class="select-wrap">
                        <select id="gender" name="gender" required>
                            <option value="" selected disabled>Select gender</option>
                            <option value="female">Female</option>
                            <option value="male">Male</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="position">Position you are applying for<span class="req">*</span></label>
                    <input type="text" id="position" name="position" placeholder="Enter position / job role" required>
                </div>

                <div class="field">
                    <label for="dob">Date Of Birth (DD/MM/YYYY)<span class="req">*</span></label>
                    <div class="input-icon">
                        <input type="text" id="dob" name="dob" placeholder="dd-mm-yyyy" required>
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.6" />
                            <path d="M3 10h18" stroke="currentColor" stroke-width="1.6" />
                            <path d="M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="resume">Upload Resume<span class="req">*</span> ( Max size 5 mb )</label>
                    <div class="file-input">
                        <label for="resume" class="file-btn">Choose File</label>
                        <span class="file-name">No file chosen</span>
                        <input type="file" id="resume" name="resume" hidden required>
                    </div>
                </div>

                <div class="field">
                    <label for="lastCompany">Last company you worked for</label>
                    <input type="text" id="lastCompany" name="lastCompany" placeholder="Enter last company name">
                </div>

                <div class="field">
                    <label>Years Of Experience<span class="req">*</span></label>
                    <div class="dual-select">
                        <div class="select-wrap">
                            <select name="expYear" required>
                                <option value="" selected disabled>Select year</option>
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5+</option>
                            </select>
                        </div>
                        <div class="select-wrap">
                            <select name="expMonth" required>
                                <option value="" selected disabled>Select month</option>
                                <option>0</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>5</option>
                                <option>6</option>
                                <option>7</option>
                                <option>8</option>
                                <option>9</option>
                                <option>10</option>
                                <option>11</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="field full">
                    <label for="comments">Reference / Comments / Questions</label>
                    <textarea id="comments" name="comments" placeholder="Type here..." rows="4"></textarea>
                </div>

            </div>

            <button type="submit" class="apply-submit-btn">
                Send Application
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </form>
    </main>

    <?php include 'footer.php'; ?>


    <script>
        const fileInput = document.getElementById('resume');
        const fileNameSpan = document.querySelector('.file-name');
        fileInput.addEventListener('change', () => {
            fileNameSpan.textContent = fileInput.files.length ? fileInput.files[0].name : 'No file chosen';
        });
    </script>


</body>