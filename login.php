<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="card">
        <div class="card2">
            <?php session_start(); ?>
            <?php if(isset($_SESSION['login_error'])): ?>
                <div class="error-message">
                    <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
                </div>
            <?php endif; ?>
            <form class="form" action="process_login.php" method="post">
                <p id="heading">Login</p>
                <div class="field">
                    <input type="text" name="username" class="input-field" placeholder="E-mail adress" autocomplete="off">
                </div>
                <div class="field">
                    <input type="password" name="password" class="input-field" placeholder="Password">
                </div>
                <div class="btn">
                    <button type="submit" class="button1">Login</button>
                    <a href="register.php" class="button2">Sign Up</a>
                </div>
                <div style="text-align:center; margin-top: 20px;">
                    <button type="button" class="button3">Forgot Password</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
