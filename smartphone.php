<!-- 
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (structure and methodology)
*/
-->
<?php session_start(); // Start the session for login checks ?>
<!doctype html>
<html lang="en">
<head>
    <title>Smartphone</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/site.css" />
</head>

<body>
    <header>
        <?php 
        // Set page title and include header navbar
        $tpagetitle = "Smartpone Details";
        require_once('master_page/header.php') 
        ?>
    </header>

    <main>
        <div class="container">
            <div class="row mt-4 mb-4">
                <div class="col">

                    <?php
                    // Load BLL, PL, DAL code files
                    require_once('api/oo_bll.inc.php');
                    require_once('api/fn_pl.inc.php');
                    require_once('api/fn_dal.inc.php');

                    // Get the phone ID from URL query string
                    $id = $_GET['id'] ?? null;

                    // Load phone details using BLL and display them
                    if ($id) {
                        $phone = jsonLoadOnePhone($id);
                        if ($phone) {
                            echo renderPhoneDetails($phone);
                        } else {
                            echo "<p>Phone not found.</p>";
                        }
                    } else {
                        echo "<p>No phone ID provided.</p>";
                    }
                    ?>

                    <!-- Favorite Button -->
                    <?php if (isset($_SESSION['username'])) { ?>
                        <form action="favoritePhone.php" method="post" class="mt-4">
                            <input type="hidden" name="phone_id" value="<?= htmlspecialchars($phone->id) ?>" />
                            <button type="submit" class="btn btn-primary">Add to Favorites</button>
                        </form>
                    <?php } else { ?>
                        <!-- Show login prompt if user is not logged in -->
                        <div class="alert alert-warning mt-4">
                            You must be logged in to add to favorites.
                            <a href="login.php" class="alert-link">Click here to log in</a>
                        </div>
                    <?php } ?>

                    <!-- Review Form -->
                    <?php if (isset($_SESSION['username'])) { ?>
                        <form action="addReview.php" method="post" class="mt-4">
                            <input type="hidden" name="phone_id" value="<?= htmlspecialchars($phone->id) ?>" />
                            <div class="mb-3">
                                <label for="review" class="form-label">Write a review:</label>
                                <textarea class="form-control" id="review" name="review" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating (1 to 10):</label>
                                <input type="number" class="form-control" id="rating" name="rating" min="1" max="10" required />
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    <?php } else { ?>
                        <!-- Show login prompt if user is not logged in -->
                        <div class="alert alert-warning mt-4">
                            You must be logged in to add a review.
                            <a href="login.php" class="alert-link">Click here to log in</a>
                        </div>
                    <?php } ?>

                    <!-- Display Comments -->
                    <?php if (isset($_SESSION['username'])) { ?>
                        <h3 class="mt-4">Comments:</h3>
                        <?php
                        $Comments = loadComments($phone->id);
                        if ($Comments) {
                            echo renderPhoneComments($Comments);
                        } else {
                            echo "<p>No reviews available for this phone.</p>";
                        }
                        ?>
                    <?php } else { ?>
                        <!-- Show login prompt if user is not logged in -->
                        <div class="alert alert-warning mt-4">
                            You must be logged in to see the reviews.
                            <a href="login.php" class="alert-link">Click here to log in</a>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <?php require_once('master_page/footer.php') ?>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>
</html>