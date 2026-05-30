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

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$reviewFile = __DIR__ . "/data/json/reviews.json";

// Get form inputs
$phoneId = $_POST['phone_id'] ?? null;
$comment = trim($_POST['review'] ?? '');
$rating = (int) ($_POST['rating'] ?? 0);
$username = $_SESSION['username'];
$timestamp = date("Y-m-d H:i:s");

// validation
if (!$phoneId || !$comment || $rating < 1 || $rating > 10) {
    echo "<p>Invalid input. Please go back and try again.</p>";
    exit;
}

// Create the review object
$newReview = [
    "username" => $username,
    "phone_id" => $phoneId,
    "rating" => $rating,
    "comment" => $comment,
    "timestamp" => $timestamp
];

// Save to file
file_put_contents($reviewFile, json_encode($newReview) . PHP_EOL, FILE_APPEND);

// Redirect back to the smartphone page
header("Location: smartphone.php?id=$phoneId");
exit;