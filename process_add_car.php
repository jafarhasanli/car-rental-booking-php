<?php
session_start();

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Load the cars data
$cars_file = 'cars.json';
$cars = json_decode(file_get_contents($cars_file), true) ?? [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = $_POST['brand'] ?? '';
    $model = $_POST['model'] ?? '';
    $year = $_POST['year'] ?? '';
    $transmission = $_POST['transmission'] ?? '';
    $fuel_type = $_POST['fuel_type'] ?? '';
    $passengers = $_POST['passengers'] ?? '';
    $daily_price_huf = $_POST['daily_price_huf'] ?? '';
    $image = $_POST['image'] ?? '';

    if (empty($brand) || empty($model) || empty($year) || empty($transmission) || empty($fuel_type) || empty($passengers) || empty($daily_price_huf)) {
        $_SESSION['message'] = "All fields except the image URL are required.";
        header("Location: addcar.php");
        exit;
    }

    $new_car = [
        'id' => count($cars) + 1, 
        'brand' => $brand,
        'model' => $model,
        'year' => $year,
        'transmission' => $transmission,
        'fuel_type' => $fuel_type,
        'passengers' => $passengers,
        'daily_price_huf' => $daily_price_huf,
        'image' => $image
    ];

    $cars[] = $new_car;

    if (file_put_contents($cars_file, json_encode($cars, JSON_PRETTY_PRINT))) {
        $_SESSION['message'] = "Car added successfully!";
    } else {
        $_SESSION['message'] = "Failed to save the car. Please try again.";
    }

    header("Location: admin_profile.php");
    exit;
} else {
    header("Location: addcar.php");
    exit;
}
