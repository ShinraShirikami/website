<!-- /*
References:
- PHP Manual (Sessions, Output Buffering, Exit Control): https://www.php.net/manual/en/
- Bootstrap 5 Documentation (Alerts, Buttons, Layout): https://getbootstrap.com/docs/5.3/
- Bootstrap 5 Quick Snippets (VS Code Extension)
- CSS layout tweaked using Composer tool and Intelliphense (VS Code)
- 4222COMP Tutorial 17 (strcuture and methodology)
*/ -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="homePage.php">
            <img src="img/logo.png" alt="Logo" width="50" height="50" class="me-2">
            <span>SmartphoneGuide</span>
        </a>
    
        <!-- Toggler button (mobile view) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

    <!--navbar content-->
    <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Home') ? 'active' : '' ?>" href="homePage.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Ranking') ? 'active' : '' ?>" href="ranking.php">Rankings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Featured Phones') ? 'active' : '' ?>" href="featuredPhones.php">Featured</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Login') ? 'active' : '' ?>" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Register') ? 'active' : '' ?>" href="register.php">Register</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($tpagetitle === 'Profile') ? 'active' : '' ?>" href="userProfile.php">My Profile</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
