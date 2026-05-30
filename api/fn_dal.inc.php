<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (structure and methodology)
*/

// Include necessary files for business logic and functions
require_once(__DIR__.'\oo_bll.inc.php');
require_once(__DIR__.'\fn_pl.inc.php');

// JSON HELPER FUNCTIONS

// Function to retrieve a single JSON object from a file based on the given ID
function jsonOne($pfile, $pid)
{
    $tsplfile = new SplFileObject($pfile); // Create a SplFileObject for the specified file
    $tsplfile->seek($pid - 1); // Move the file pointer to the specified line (ID)
    $tdata = json_decode($tsplfile->current()); // Decode the current line as JSON
    return $tdata; // Return the decoded data
}

// Function to retrieve all JSON objects from a file
function jsonAll($pfile)
{
    $tentries = file($pfile); // Read all lines from the file into an array
    $tarray = []; // Initialize an empty array to hold the decoded JSON objects

    // Loop through each entry in the file
    foreach ($tentries as $tentry) {
        $decoded = json_decode($tentry); // Decode the current line as JSON
        if ($decoded !== null) {
            $tarray[] = $decoded; // Add the decoded object to the array if valid
        } else {
            // Log an error if the JSON is invalid
            error_log("Invalid JSON line in $pfile: " . trim($tentry));
        }
    }

    return $tarray; // Return the array of decoded JSON objects
}

// Function to load a single smartphone object based on its ID
function jsonLoadOnePhone($id): BLLSmartphone {
    $tphone = new BLLSmartphone(); // Create a new instance of BLLSmartphone
    $tphone->fromArray(jsonOne('data/json/phoneModel.json', $id)); // Populate it from the JSON data
    return $tphone; // Return the populated smartphone object
}

// Function to load all smartphone objects from the JSON file
function jsonLoadAllPhone(): array {
    $tarry = jsonAll('data/json/phoneModel.json'); // Get all phone data from the JSON file
    return array_filter(array_map(function($phone) {
        if ($phone === null) return null; // Prevents crash if phone is null

        $tphone = new BLLSmartphone(); // Create a new instance of BLLSmartphone
        $tphone->fromArray($phone); // Populate it from the JSON data
        return $tphone; // Return the populated smartphone object
    }, $tarry)); // Return an array of all smartphone objects
}

// Function to load comments for a specific phone based on its ID
function loadComments($id): array {
    $tfile = __DIR__ . '/../data/json/reviews.json'; // Path to the reviews JSON file
    $treviews = file($tfile); // Read all lines from the reviews file
    $tarray = []; // Initialize an empty array to hold the comments

    // Loop through each review in the file
    foreach ($treviews as $treview) {
        $decoded = json_decode($treview, true); // Decode the current review as an associative array
        if ($decoded !== null && $decoded['phone_id'] == $id) {
            $tarray[] = $decoded; // Add the review to the array if it matches the phone ID
        } else {
            // Log an error if the JSON is invalid
            error_log("Invalid JSON line in $tfile: " . trim($treview));
        }
    }

    return $tarray; // Return the array of comments for the specified phone
}
?>