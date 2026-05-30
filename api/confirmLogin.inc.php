<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (structure and methodology)
*/

// Start the session to access session variables
session_start();

// Check if the 'username' session variable is not set
if (!isset($_SESSION['username'])) {
    // If the user is not logged in, display an access denied message
    echo <<<HTML
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Access Denied</title>
        <!-- Link to Bootstrap CSS for styling -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="css/site.css">
    </head>
    <body class="d-flex flex-column min-vh-100">
        <main class="container my-5 flex-grow-1">
            <div class="alert alert-warning text-center shadow-sm p-4" style="max-width: 500px; margin: auto;">
                <h4 class="alert-heading">Login Required</h4>
                <p>You must be logged in to view your profile.</p>
                <!-- Button to redirect to the login page -->
                <a href="login.php" class="btn btn-primary mt-3">Login</a>
                <!-- Button to redirect to the registration page -->
                <a href="register.php" class="btn btn-outline-primary mt-3">Register</a>
            </div>
        </main>
    </body>
    </html>
    HTML;
    // Terminate the script to prevent further execution
    exit;
} 