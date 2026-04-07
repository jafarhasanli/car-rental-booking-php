<?php
session_start();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = filter_input(INPUT_POST, 'fullName', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    // Validate password strength
    $passwordRegex = "/^(?=.*[a-z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8,16}/";
    if (!preg_match($passwordRegex, $password)) {
        $_SESSION['message'] = "Password must be 8-16 characters and include at least one number and one symbol.";
        header("Location: register.php");
        exit;
    }

    // Hash the password for security
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Read the current users from the file
    $file = 'users.json';
    $current_data = file_exists($file) ? file_get_contents($file) : '[]';
    $array_data = json_decode($current_data, true);

    // Check if email already exists
    foreach ($array_data as $user) {
        if ($user['email'] === $email) {
            $_SESSION['message'] = "An account with this email already exists.";
            header("Location: register.php");
            exit;
        }
    }

    // Append the new user
    $new_user = array(
        'fullName' => $fullName,
        'email' => $email,
        'password' => $passwordHash
    );
    $array_data[] = $new_user;

    // Encode back to JSON and write to the file
    if (!file_put_contents($file, json_encode($array_data, JSON_PRETTY_PRINT))) {
        $_SESSION['message'] = "Error writing to file.";
    } else {
        $_SESSION['message'] = "Registration successful! You can now <a href='login.php'>Log in</a>.";
    }
    header("Location: register.php");
    exit;
}
?>
