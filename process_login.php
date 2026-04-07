<?php
session_start();

// Admin credentials
$admin_email = "admin@ikarrental.hu";
$admin_password = "admin";

// Function to retrieve stored user data
function getUserData() {
    $json = file_get_contents('users.json');
    return json_decode($json, true);
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$users = getUserData();
$loginSuccessful = false;

// Check if the credentials match the admin
if ($username === $admin_email && $password === $admin_password) {
    $_SESSION['admin_logged_in'] = true;
    header('Location: admin_profile.php'); // Redirect to admin profile
    exit;
}


// Check regular user credentials
foreach ($users as $user) {
    if ($user['email'] === $username && password_verify($password, $user['password'])) {
        $loginSuccessful = true;
        // Store user details in session
        $_SESSION['username'] = $username;
        $_SESSION['user_full_name'] = $user['fullName'];
        $_SESSION['user_email'] = $user['email'];
        break;
    }
}

if ($loginSuccessful) {
    header('Location: menu.php'); 
    exit;
} else {
    $_SESSION['login_error'] = 'Invalid username or password';
    header('Location: login.php'); 
    exit;
}
?>
