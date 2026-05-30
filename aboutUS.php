<!doctype html>
<html lang="en">
    <head>
        <title>About Us</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <link rel="stylesheet" href="css/site.css" />
    </head>

    <body>
        <header>
            <?php 
            $tpagetitle = "Contact Us";
            require_once('master_page/header.php') 
            ?>
        </header>
        <main class="container my-5">
        <h1 class="text-center mb-4">About SmartphoneGuide</h1>
        <p class="lead text-center">Your trusted platform to compare smartphones, read reviews, and find the perfect phone for you.</p>
        
        <div class="row mt-5">
            <div class="col-md-6">
                <h4>Our Mission</h4>
                <p>We aim to make it easy for users to explore the latest smartphones, check rankings, and read real user reviews — all in one place.</p>
            </div>
            <div class="col-md-6">
                <h4>Why Choose Us?</h4>
                <ul>
                    <li>Up-to-date smartphone comparisons</li>
                    <li>User-powered reviews and ratings</li>
                    <li>Simple, fast, and mobile-friendly</li>
                </ul>
            </div>
        </div>
        </main>
        <footer>
            <?php require_once('master_page/footer.php')  ?>
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
