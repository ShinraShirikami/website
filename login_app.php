<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/
session_start();
$filepath = __DIR__ . "/data/json/userProfileDetails.json";

// Get form input
$userinput = trim($_POST['userinput'] ?? '');
$password  = $_POST['password'] ?? '';

$found = false;
$users = file_exists($filepath) ? file($filepath) : [];

foreach ($users as $line) {
    $user = json_decode($line, true);

    // Match by username OR email
    if ($user && ($user["username"] === $userinput || $user["email"] === $userinput)) {
        // Check password
        if (password_verify($password, $user["passwordHash"])) {
            $found = true;
            $_SESSION['username'] = $user["username"];
            $_SESSION['email'] = $user["email"];
            $_SESSION['firstName'] = $user["firstName"];
            $_SESSION['lastName'] = $user["lastName"];
            $_SESSION['favouritePhoneId'] = $user["favouritePhoneId"] ?? '';
            header("Location: homePage.php");
            exit;
        }
    }
}

// If not found, show error
?>
<!doctype html>
<html lang="en">
    <head>
        <title>Login Failed</title>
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
            $tpagetitle = "Login Failed";
            // Include the header file
            require_once('master_page/header.php') 
            ?>
        </header>
        <!-- a page for when the login fails -->
        <main class="container flex-grow-1 my-5">
            <div class="alert alert-danger text-center shadow-sm p-4" style="max-width: 500px; margin: auto;">
                <h4 class="alert-heading">Login Failed</h4>
                <p>Invalid username/email or password. Please try again.</p>
                <a href="login.php" class="btn btn-danger mt-3">Back to Login</a>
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
