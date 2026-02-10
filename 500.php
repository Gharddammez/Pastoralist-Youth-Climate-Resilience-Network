<?php
http_response_code(500);
include 'partials/head.php';
?>

<div class="error-page">
    <div class="container">
        <h1>500 - Server Error</h1>
        <p>Sorry, something went wrong on our end. We're working to fix it.</p>
        <a href="/" class="btn">Return to Home</a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
