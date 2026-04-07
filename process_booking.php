<?php
session_start();

$car_id = $_POST['car_id'] ?? '';
$start_date = isset($_POST['start_date']) ? new DateTime($_POST['start_date']) : null;
$end_date = isset($_POST['end_date']) ? new DateTime($_POST['end_date']) : null;


if (!isset($_SESSION['username'])) {
    $_SESSION['message'] = "You must be logged in to book a car.";
    header("Location: login.php");
    exit;
}

// Get the user's email from the session
$user_email = $_SESSION['user_email'] ?? null;

if (!$car_id || !$start_date || !$end_date || $end_date < $start_date) {
    $_SESSION['message'] = "Invalid booking request. Please check your data and try again.";
    include 'booking_failure.php';
    exit;
}

function getCarDetails($car_id) {
    $jsonData = file_get_contents('cars.json');
    $cars = json_decode($jsonData, true);
    foreach ($cars as $car) {
        if ($car['id'] == $car_id) {
            return $car;
        }
    }
    return null;
}

function generateDayList($start_date, $end_date) {
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($start_date, $interval, $end_date->modify('+1 day'));
    $days = [];
    foreach ($period as $date) {
        $days[] = $date->format('m-d-Y');
    }
    return $days;
}

$carDetails = getCarDetails($car_id);
if (!$carDetails) {
    $_SESSION['message'] = "Invalid car ID. No such car found.";
    include 'booking_failure.php';
    exit;
}

// Set car details in session for success or failure cases
$_SESSION['car_brand'] = $carDetails['brand'];
$_SESSION['car_model'] = $carDetails['model'];
$_SESSION['car_image'] = $carDetails['image'];

$bookings = json_decode(file_get_contents('bookings.json'), true) ?? [];
$dayList = generateDayList($start_date, $end_date);

// Check for conflicts in global bookings and user's existing bookings
foreach ($bookings as $booking) {
    if (!isset($booking['user_email']) && $booking['car_id'] == $car_id) {
        foreach ($booking['booked_dates'] as $booked_date) {
            if (in_array($booked_date, $dayList)) {
                $_SESSION['message'] = "The car is already booked for one or more of the selected dates.";
                include 'booking_failure.php';
                exit;
            }
        }
    }

    // Check user-specific bookings for the car
    if (isset($booking['user_email']) && $booking['user_email'] === $user_email && $booking['car_id'] == $car_id) {
        foreach ($booking['booked_dates'] as $booked_date) {
            if (in_array($booked_date, $dayList)) {
                $_SESSION['message'] = "You have already booked this car for one or more of the selected dates.";
                include 'booking_failure.php';
                exit;
            }
        }
    }
}

// Update global booked dates for the car
$globalBookingIndex = null;
foreach ($bookings as $index => $booking) {
    if (!isset($booking['user_email']) && $booking['car_id'] == $car_id) {
        $globalBookingIndex = $index;
        break;
    }
}

if ($globalBookingIndex !== null) {
    $bookings[$globalBookingIndex]['booked_dates'] = array_unique(array_merge(
        $bookings[$globalBookingIndex]['booked_dates'],
        $dayList
    ));
} else {
    $bookings[] = [
        'car_id' => $car_id,
        'booked_dates' => $dayList
    ];
}

// Add a user-specific booking
$bookings[] = [
    'car_id' => $car_id,
    'booked_dates' => $dayList,
    'user_email' => $user_email,
];

// Save updated bookings
file_put_contents('bookings.json', json_encode($bookings, JSON_PRETTY_PRINT));

// Calculate the total price
$total_price = count($dayList) * $carDetails['daily_price_huf'];
$_SESSION['message'] = "{$carDetails['brand']} {$carDetails['model']} successfully booked for the selected dates.";
$_SESSION['day_list'] = $dayList;
$_SESSION['total_price'] = $total_price;



include 'booking_success.php';
?>
