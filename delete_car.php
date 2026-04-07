<?php
session_start();

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Get the car ID from the query string
$car_id = $_GET['car_id'] ?? null;

if (!$car_id) {
    $_SESSION['message'] = "Car ID not provided.";
    header("Location: admin_profile.php");
    exit;
}

// Load the cars and bookings data
$cars_file = 'cars.json';
$bookings_file = 'bookings.json';

$cars = json_decode(file_get_contents($cars_file), true) ?? [];
$bookings = json_decode(file_get_contents($bookings_file), true) ?? [];

// Remove the car from the cars array
$car_found = false;
foreach ($cars as $index => $car) {
    if ($car['id'] == $car_id) {
        $car_found = true;
        unset($cars[$index]);
        break;
    }
}

if (!$car_found) {
    $_SESSION['message'] = "Car not found.";
    header("Location: admin_profile.php");
    exit;
}

$cars = array_values($cars);


file_put_contents($cars_file, json_encode($cars, JSON_PRETTY_PRINT));


$bookings = array_filter($bookings, function ($booking) use ($car_id) {
    return $booking['car_id'] != $car_id;
});


file_put_contents($bookings_file, json_encode($bookings, JSON_PRETTY_PRINT));


$_SESSION['message'] = "Car and associated bookings deleted successfully.";
header("Location: admin_profile.php");
exit;
