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
        <title>Register</title>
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
            $tpagetitle = "Register";
            require_once('master_page/header.php') 
            ?>
        </header>
        <main class="container my-4 flex-grow-1">
            <form action="register_app.php" method="post" class="custom-form">
                <h1>Register</h1>
                <!-- email zone -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id="email"
                        aria-describedby="emailHelpId"
                        placeholder="abc@mail.com"
                    />
                    <small id="emailHelpId" class="form-text text-muted"></small>
                </div>
                <!-- firstName zone -->
                <div class="mb-3">
                    <label for="firstname" class="form-label">First Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="firstName"
                        id="firstName"
                        aria-describedby="firstNameHelpId"
                        placeholder="First Name"
                    />
                    <small id="firstNameHelpId" class="form-text text-muted"></small>
                </div>
                <!-- lastname zone -->
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="lastName"
                        id="lastName"
                        aria-describedby="lastNameHelpId"
                        placeholder="lastName"
                    />
                    <small id="lastNameHelpId" class="form-text text-muted"></small>
                </div>
                <!-- username zone -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="username"
                        id="username"
                        aria-describedby="usernameHelpId"
                        placeholder="Username"
                    />
                    <small id="usernameHelpId" class="form-text text-muted"></small>
                </div>
                <!-- password zone -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id="password"
                        aria-describedby="passwordHelpId"
                        placeholder="*********"
                    />
                    <small id="passwordHelpId" class="form-text text-muted"></small>
                </div>
                <!-- in case the use has an account aready then the user can login via the link -->
                <div class="mb-3 text-center">
                <a href="login.php">Already have an account? login</a>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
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
