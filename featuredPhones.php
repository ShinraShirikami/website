<!-- /*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/ -->
<!doctype html>
<html lang="en">
    <head>
        <title>Featured Smartphones</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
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
            $tpagetitle = "Featured Phones";
            require_once('master_page/header.php') 
            ?>
        </header>
        <main>
            <div class="container my-4">
                <h1>Featured Phones</h1>
                <p>Explore our featured phones and find the best one for you!</p>
            </div>

            <div class="container my-4">
                <h2>Featured Phones</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php
                    // Load the necessary classes and functions
                    require_once('api/oo_bll.inc.php');
                    require_once('api/fn_pl.inc.php');
                    require_once('api/fn_dal.inc.php');

                    $phones = jsonLoadAllPhone();
                    // for eac phone in the array, render the phone summary
                    foreach ($phones as $phone) {
                        echo renderPhoneSummary($phone);
                    }
                    ?>
                </div>
            </div>
        </div>
        </main>
        <footer class="footer">
            <?php require_once('master_page/footer.php') ?>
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
