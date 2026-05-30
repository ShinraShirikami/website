<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (structure and methodology)
*/

// Require login before accessing this page
require_once('api/confirmLogin.inc.php');
// Load phone classes and functions
require_once('api/oo_bll.inc.php');
require_once('api/fn_pl.inc.php');
require_once('api/fn_dal.inc.php');
?>
<!doctype html>
<html lang="en">
<head>
    <title>User Profile</title>
    <!-- Meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/site.css" />
</head>

<body>
    <header>
        <?php 
        // Page title and include header bar
        $tpagetitle = "Profile";
        require_once('master_page/header.php') 
        ?>
    </header>

    <main class="flex-grow-1 container my-5">
        <div class="custom form bg-light">
            <h1 class="text-center">User Profile</h1>
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <!-- Show user profile fields -->
                    <form action="userProfile_app.php" method="post" class="custom-form">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" id="username" value="<?php echo $_SESSION['username']; ?>" readonly />
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email" value="<?php echo $_SESSION['email']; ?>" readonly />
                        </div>
                        <div class="mb-3">
                            <label for="firstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" name="firstName" id="firstName" value="<?php echo $_SESSION['firstName']; ?>" readonly />
                        </div>
                        <div class="mb-3">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="lastName" id="lastName" value="<?php echo $_SESSION['lastName']; ?>" readonly />
                        </div>
                        <!-- Logout button -->
                        <button type="button" class="btn btn-danger" onclick="window.location.href='logout.php'">Log Out</button>
                    </form>

                    <?php
                    // If user has a favorite phone saved, display it
                    if (!empty($_SESSION['favouritePhoneId'])) {
                        $favId = $_SESSION['favouritePhoneId'];
                        $favPhone = jsonLoadOnePhone($favId);

                        if ($favPhone) {
                            $imgPath = "img/phone/{$favPhone->id}.png";
                            if (!file_exists($imgPath)) $imgPath = "img/phone/blank.png";
                            ?>
                            <hr>
                            <h3>Your Favourite Phone</h3>
                            <div class="d-flex align-items-center gap-3 my-3">
                                <img src="<?= $imgPath ?>" alt="<?= $favPhone->model ?>" style="width: 100px;">
                                <div>
                                    <strong><?= $favPhone->manufacturer ?> - <?= $favPhone->model ?></strong><br>
                                    <a href="smartphone.php?id=<?= $favPhone->id ?>" class="btn btn-sm btn-outline-primary mt-2">View Details</a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <?php require_once('master_page/footer.php') ?>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</body>
</html>