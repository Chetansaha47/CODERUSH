<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Desktop Only Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Ensures the warning takes up the full viewport height */
        .full-viewport-warning {
            min-height: 100vh;
        }
    </style>
</head>
<body>

    <?php
        // Your PHP logic (e.g., header includes, data checks)
    ?>

    <div class="full-viewport-warning d-flex align-items-center justify-content-center bg-light text-center d-xl-none">
        <div class="container p-4">
            <i class="bi bi-display-fill text-danger" style="font-size: 4rem;"></i>
            <h1 class="display-3 mt-3 mb-4 text-danger fw-bold">Access Restricted</h1>
            <p class="lead">
                This specific application interface requires a larger display for optimal viewing and interaction.
            </p>
            <p class="fs-5">
                Please switch to a screen resolution of **1200 pixels or wider** (Full Desktop Monitor).
            </p>
            <div class="mt-4">
                <i class="bi bi-phone me-2 text-secondary"></i> 
                <i class="bi bi-tablet me-2 text-secondary"></i> 
                <span class="text-muted">Not Supported</span> 
                <i class="bi bi-pc-display-horizontal ms-3 text-success"></i>
                <span class="text-muted">Required</span>
            </div>
            <hr class="my-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-house-door-fill me-2"></i> Go to Mobile Home Page
            </a>
        </div>
    </div>


    <div class="d-none d-xl-block">
        <div class="container mt-5 text-center">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
            <h1 class="mt-3">Welcome to the Desktop Interface</h1>
            <p class="lead">You are viewing on the required Extra-Large screen size.</p>
            <hr>
            <?php 
                // Any desktop-specific PHP content or HTML structure goes here.
                // e.g., include('desktop_dashboard_content.html');
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>