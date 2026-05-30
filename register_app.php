<?php
/*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/
// This script handles user registration by validating input, checking for existing users, and saving new user data to a JSON file.
$filepath=__DIR__."/data/json/userProfileDetails.json";
// Get form input
$email= trim($_POST['email'] ?? '');
$firstName= trim($_POST['firstName'] ?? '');
$lastName= trim($_POST['lastName'] ?? '');
$username= trim($_POST['username'] ?? '');
$password= $_POST['password'] ?? '';

$errors = [];
if (!$email || !$password) $errors[] = "Email and password are required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
//
$users = file_exists($filepath) ? file($filepath) : [];
foreach ($users as $line) {
    $existingUser = json_decode($line, true);
    if ($existingUser && $existingUser["email"] === $email) {
        $errors[] = "Email already registered.";
        break;
    }
}

// Stop if errors
if (!empty($errors)) {
    echo "<h3>Registration Failed</h3><ul>";
    foreach ($errors as $err) echo "<li>$err</li>";
    echo "</ul><a href='register.php'>Try again</a>";
    exit;
}

// Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Create new user object
$newUser = [
    "username"         => $username,
    "firstName"        => $firstName,
    "lastName"         => $lastName,
    "email"            => $email,
    "passwordHash"     => $passwordHash,
    "favouritePhoneId" => null
];

// Save to userProfileDetails.json
file_put_contents($filepath, json_encode($newUser) . PHP_EOL, FILE_APPEND);
?>
<!doctype html>
<html lang="en">
    <?php session_start(); ?>
<head>
    <title>Registration Successful</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/site.css" />
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <?php 
        $tpagetitle = "Registration Success";
        require_once('master_page/header.php');
        ?>
    </header>
    <!-- successful registration message -->
    <main class="container my-4 flex-grow-1">
        <div class="confirmation-container">
            <h1 class="text-center">&checkmark;</h1>
            <h1>Registration Successful</h1>
            <p>Thank you for registering!</p>
            <p>Your account has been created successfully.</p>
            <a href="homePage.php" class="btn btn-primary mt-3">Go to Home</a>
        </div>
    </main>

    <footer class="footer">
        <?php require_once('master_page/footer.php'); ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

