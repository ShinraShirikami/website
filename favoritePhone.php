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

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get phone ID from POST
$phoneId = $_POST['phone_id'] ?? null;
if (!$phoneId) {
    echo "No phone ID received.";
    exit;
}

// Read all users
$users = file_exists($filepath) ? file($filepath) : [];
$updatedUsers = [];

foreach ($users as $line) {
    $user = json_decode($line, true);

    // Match the currently logged-in user
    if ($user['username'] === $_SESSION['username']) {
        $user['favouritePhoneId'] = $phoneId;
        $_SESSION['favouritePhoneId'] = $phoneId; // update session too
    }

    $updatedUsers[] = json_encode($user);
}

// Save updated users back to file
file_put_contents($filepath, implode(PHP_EOL, $updatedUsers) . PHP_EOL);

// Redirect to user profile
header("Location: userProfile.php");
exit;
?>