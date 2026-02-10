<?php
// Set 404 HTTP status code
http_response_code(404);

// Log 404 error if logging function exists
if (function_exists('log_info')) {
    log_info('404 Page Not Found', [
        'requested_url' => $_SERVER['REQUEST_URI'] ?? 'unknown',
        'referer' => $_SERVER['HTTP_REFERER'] ?? 'none',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ]);
} else {
    // Fallback error logging if log_info is not available
    error_log('404 Page Not Found - ' . ($_SERVER['REQUEST_URI'] ?? 'unknown'));
}

// Include layout files
include './layouts/layout-top.php';
?>

<!-- 404 Section Start -->
<section class="error-section p-t-120 p-b-120 p-t-xs-80 p-b-xs-80" style="background-image: url(assets/img/bg/error-bg.webp)">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="error-content text-center">
                    <!-- Error Animation -->
                    <div class="error-animation mb-5">
                        <div class="error-number">
                            <span class="number">4</span>
                            <span class="number">0</span>
                            <span class="number">4</span>
                        </div>
                        <div class="error-icon">
                            <img src="assets/img/icons/error-icon.svg" alt="Error Icon">
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div class="error-message">
                        <h1 class="error-title">Oops! Page Not Found</h1>
                        <p class="error-subtitle">
                            Sorry, the page you are looking for doesn't exist or has been moved.
                            Don't worry, even the best explorers sometimes take a wrong turn!
                        </p>
                    </div>

                    <!-- Error Description -->
                    <div class="error-description mt-4">
                        <p>
                            The page you're trying to reach may have been removed, had its name changed,
                            or is temporarily unavailable. Let's get you back on track to explore our
                            environmental initiatives and make a positive impact together.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="error-actions mt-5">
                        <div class="row justify-content-center">
                            <div class="col-md-6 col-sm-8">
                                <a href="index.php" class="e-primary-btn btn-large mb-3">
                                    <i class="fa-solid fa-home"></i>
                                    Back to Home
                                </a>
                                <a href="javascript:history.back()" class="e-secondary-btn btn-large">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    Go Back
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="error-quick-links mt-5">
                        <h5 class="mb-4">Or explore these popular pages:</h5>
                        <div class="quick-links-grid">
                            <a href="about.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-leaf"></i>
                                </div>
                                <div class="link-content">
                                    <h6>About Us</h6>
                                    <p>Learn about our mission</p>
                                </div>
                            </a>

                            <a href="services.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-recycle"></i>
                                </div>
                                <div class="link-content">
                                    <h6>Our Services</h6>
                                    <p>Environmental solutions</p>
                                </div>
                            </a>

                            <a href="project.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-seedling"></i>
                                </div>
                                <div class="link-content">
                                    <h6>Projects</h6>
                                    <p>Ongoing initiatives</p>
                                </div>
                            </a>

                            <a href="camping.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-heart"></i>
                                </div>
                                <div class="link-content">
                                    <h6>Campaigns</h6>
                                    <p>Join our causes</p>
                                </div>
                            </a>

                            <a href="volunteer.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <div class="link-content">
                                    <h6>Volunteer</h6>
                                    <p>Get involved</p>
                                </div>
                            </a>

                            <a href="contact.php" class="quick-link-card">
                                <div class="link-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="link-content">
                                    <h6>Contact Us</h6>
                                    <p>Get in touch</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Search Suggestion -->
                    <div class="error-search mt-5">
                        <p class="mb-3">Looking for something specific?</p>
                        <div class="search-suggestion">
                            <a href="donations.php" class="suggestion-btn">
                                <i class="fa-solid fa-donate"></i>
                                Make a Donation
                            </a>
                            <a href="be-volunteer.php" class="suggestion-btn">
                                <i class="fa-solid fa-handshake"></i>
                                Join as Volunteer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Shapes -->
    <div class="error-shape-1">
        <img src="assets/img/shapes/shape-20.webp" alt="Background Shape">
    </div>
    <div class="error-shape-2">
        <img src="assets/img/shapes/shape-21.webp" alt="Background Shape">
    </div>
</section>
<!-- 404 Section End -->

<?php include './layouts/layout-bottom.php'; ?>
