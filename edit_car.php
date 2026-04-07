<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$car_id = $_GET['car_id'] ?? null;

if (!$car_id) {
    $_SESSION['message'] = "Car ID not provided.";
    header("Location: admin_profile.php");
    exit;
}

$cars_file = 'cars.json';
$cars = json_decode(file_get_contents($cars_file), true) ?? [];

$car = null;
foreach ($cars as $index => $c) {
    if ($c['id'] == $car_id) {
        $car = $c;
        $car_index = $index;
        break;
    }
}

if (!$car) {
    $_SESSION['message'] = "Car not found.";
    header("Location: admin_profile.php");
    exit;
}

// Handle form submission for updating car
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cars[$car_index]['brand'] = $_POST['brand'] ?? $car['brand'];
    $cars[$car_index]['model'] = $_POST['model'] ?? $car['model'];
    $cars[$car_index]['year'] = $_POST['year'] ?? $car['year'];
    $cars[$car_index]['transmission'] = $_POST['transmission'] ?? $car['transmission'];
    $cars[$car_index]['fuel_type'] = $_POST['fuel_type'] ?? $car['fuel_type'];
    $cars[$car_index]['passengers'] = $_POST['passengers'] ?? $car['passengers'];
    $cars[$car_index]['daily_price_huf'] = $_POST['daily_price_huf'] ?? $car['daily_price_huf'];
    $cars[$car_index]['image'] = $_POST['image'] ?? $car['image'];

    // Save updated cars data back to cars.json
    file_put_contents($cars_file, json_encode($cars, JSON_PRETTY_PRINT));

    $_SESSION['message'] = "Car details updated successfully.";
    header("Location: admin_profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="container mx-auto max-w-lg p-6 bg-white rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6">Edit Car</h1>
        <form action="" method="POST">
            <div class="mb-4">
                <label for="brand" class="block font-medium mb-1">Brand:</label>
                <input type="text" id="brand" name="brand" value="<?= htmlspecialchars($car['brand']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="model" class="block font-medium mb-1">Model:</label>
                <input type="text" id="model" name="model" value="<?= htmlspecialchars($car['model']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="year" class="block font-medium mb-1">Year:</label>
                <input type="number" id="year" name="year" value="<?= htmlspecialchars($car['year']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="transmission" class="block font-medium mb-1">Transmission:</label>
                <input type="text" id="transmission" name="transmission" value="<?= htmlspecialchars($car['transmission']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="fuel_type" class="block font-medium mb-1">Fuel Type:</label>
                <input type="text" id="fuel_type" name="fuel_type" value="<?= htmlspecialchars($car['fuel_type']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="passengers" class="block font-medium mb-1">Passengers:</label>
                <input type="number" id="passengers" name="passengers" value="<?= htmlspecialchars($car['passengers']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="daily_price_huf" class="block font-medium mb-1">Daily Price (HUF):</label>
                <input type="number" id="daily_price_huf" name="daily_price_huf" value="<?= htmlspecialchars($car['daily_price_huf']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="mb-4">
                <label for="image" class="block font-medium mb-1">Image URL:</label>
                <input type="text" id="image" name="image" value="<?= htmlspecialchars($car['image']) ?>" class="input input-bordered w-full" required>
            </div>
            <div class="flex justify-between">
                <button type="submit" class="btn btn-primary">Update Car</button>
                <a href="admin_profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
