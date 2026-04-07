<?php
$json_data = file_get_contents('cars.json');
if ($json_data === false) {
    die("<p>Error loading car data.</p>");
}

$cars = json_decode($json_data, true);
if ($cars === null) {
    die("<p>Error decoding car data.</p>");
}

$car_id = $_GET['car_id'] ?? 0;

$car = array_filter($cars, function ($car) use ($car_id) {
    return $car['id'] == $car_id;
});

$car = array_values($car)[0] ?? null;

if (!$car) {
    die("<p>Car not found.</p>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?> - Car Details</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet">
    <meta name="description" content="Detailed view of <?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?>, available for rent. Click to learn more about this vehicle.">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="">
    <div class="container mx-auto mt-10 p-5 bg-blue-100 shadow-xl rounded-xl">
        <h1 class="text-2xl font-bold text-center mb-5 text-secondary">Car Details: <?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></h1>
        <div class="flex flex-col items-center">
            <img src="<?= htmlspecialchars($car['image']) ?>" alt="Image of <?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?>" class="mb-3 max-w-xs">
            <p class="text-gray-800"><strong>Year:</strong> <?= htmlspecialchars($car['year']) ?></p>
            <p class="text-gray-800"><strong>Transmission:</strong> <?= htmlspecialchars($car['transmission']) ?></p>
            <p class="text-gray-800"><strong>Fuel Type:</strong> <?= htmlspecialchars($car['fuel_type']) ?></p>
            <p class="text-gray-800"><strong>Passengers:</strong> <?= htmlspecialchars($car['passengers']) ?></p>
            <p class="text-gray-800"><strong>Daily Price:</strong> <?= htmlspecialchars($car['daily_price_huf']) ?> HUF</p>

            
       

            <div class="flex space-x-4 mt-5">
                <a href="book_car.php?car_id=<?= $car['id'] ?>" class="btn btn-primary mt-4">Book Now</a>
                <!-- <a href="menu.php" class="btn btn-secondary mt-4">Return to Homepage</a> -->
            </div>
        </div>
    </div>
</body>
</html>

