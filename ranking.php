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
    <title>Phone Rankings</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/site.css" />
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <?php 
        $tpagetitle = "Ranking";
        require_once("master_page/header.php"); 
        ?>
    </header>

    <main class="container my-4 flex-grow-1">
        <?php
        // Load the necessary classes and functions
        require_once('api/oo_bll.inc.php');
        require_once('api/fn_pl.inc.php');
        require_once('api/fn_dal.inc.php');

        $phones = jsonLoadAllPhone();

        usort($phones, function ($a, $b) {
            return $b->ratingScore <=> $a->ratingScore;
        });
        ?>

        <h1>Smartphone Rankings</h1>
        <!-- the ranking table -->
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Image</th>
                    <th>Phone</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Render each phone in the ranking table
                $rank = 1;
                foreach ($phones as $phone) {
                    echo renderPhoneRow($phone, $rank);
                    $rank++;
                }
                ?>
            </tbody>
        </table>
    </main>

    <footer class="footer">
        <?php require_once('master_page/footer.php'); ?>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
