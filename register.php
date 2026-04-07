<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php session_start(); ?>
    <div class="card">
        <div class="card2">
            <?php
            if(isset($_SESSION['message'])) {
                echo '<div class="success-message">' . $_SESSION['message'] . '</div>';
                unset($_SESSION['message']); // Clear the message so it doesn't keep appearing
            }
            ?>
            <form class="form" action="process_register.php" method="post">
                <p id="heading">Registration</p>
                <div class="field">
                    <input type="text" class="input-field" placeholder="Full Name" name="fullName" required autocomplete="off">
                </div>
                <div class="field">
                    <input type="email" class="input-field" placeholder="Email Address" name="email" required>
                </div>
                <div class="field">
                    <input type="password" class="input-field" placeholder="Password" name="password" required>
                    <small>Password must be 8-16 characters and include a number and a symbol.</small>
                </div>
                <div class="btn">
                    <button class="button1" type="submit">Register</button>
                    <button class="button2" type="button" onclick="window.location.href='login.php';">Back to Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
