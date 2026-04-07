<!DOCTYPE html>
<html lang="en" data-theme="<?= $_GET['theme'] ?? 'default' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iKarRental - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .slider-container {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slider-label {
            margin: 0 10px;
        }
    </style>
</head>

<body>
    <?php
    session_start();

    // Check if the user is logged in as admin
    $isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];

    $json_data = file_get_contents('cars.json');
    $cars = json_decode($json_data, true);

    $search = $_GET['search'] ?? '';
    $transmissionFilter = $_GET['transmission'] ?? '';
    $passengersFilter = $_GET['passengers'] ?? '';
    $yearFilter = $_GET['year'] ?? '';
    $minPriceFilter = $_GET['min_price'] ?? 0;
    $maxPriceFilter = $_GET['max_price'] ?? 999999;
    ?>

    <h1 class="text-3xl text-primary font-bold text-center py-5">Admin Dashboard - iKarRental Cars</h1>

    <nav class="flex justify-end">
        <span class="mr-4">Welcome, <?= htmlspecialchars($_SESSION['user_full_name'] ?? 'Admin') ?>!</span>
        <a href="profile_of_admin.php" class="btn btn-primary">Profile</a>
        <a href="logout.php" class="btn btn-secondary ml-2">Logout</a>
    </nav>

    <div class="md:w-8/12 mx-auto p-3">
        <h2 class="mb-3 text-xl text-bold text-secondary">Filters and Options</h2>
        <form action="" method="GET" class="grid lg:grid-cols-6 grid-cols-1 gap-3">
            <label class="input input-bordered flex items-center lg:col-span-2">
                <input type="text" class="grow" placeholder="Search by Brand or Model" name="search" value="<?= $search ?>" />
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-70">
                    <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7 a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                </svg>
            </label>
            <select class="select select-bordered w-full" name="transmission">
                <option disabled selected>Filter by Transmission</option>
                <option value="Automatic" <?= $transmissionFilter === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                <option value="Manual" <?= $transmissionFilter === 'Manual' ? 'selected' : '' ?>>Manual</option>
            </select>
            <select class="select select-bordered w-full" name="passengers">
                <option disabled selected>Filter by Passengers</option>
                <option value="4" <?= $passengersFilter === '4' ? 'selected' : '' ?>>4+</option>
                <option value="5" <?= $passengersFilter === '5' ? 'selected' : '' ?>>5+</option>
                <option value="7" <?= $passengersFilter === '7' ? 'selected' : '' ?>>7+</option>
            </select>
            <select class="select select-bordered w-full" name="year">
                <option disabled selected>Filter by Year</option>
                <option value="2020" <?= $yearFilter === '2020' ? 'selected' : '' ?>>2020+</option>
                <option value="2018" <?= $yearFilter === '2018' ? 'selected' : '' ?>>2018+</option>
                <option value="2016" <?= $yearFilter === '2016' ? 'selected' : '' ?>>2016+</option>
                <option value="2014" <?= $yearFilter === '2014' ? 'selected' : '' ?>>2014+</option>
            </select>

            <div class="lg:col-span-2">
                <div class="slider-container">
                    <span>Min Price: <span id="min_price_label"><?= $minPriceFilter ?></span> HUF</span>
                    <input type="range" id="min_price" name="min_price" class="price-input" min="0" max="50000" value="<?= $minPriceFilter ?>" oninput="validatePrice()">
                    <input type="range" id="max_price" name="max_price" class="price-input" min="0" max="50000" value="<?= $maxPriceFilter ?>" oninput="validatePrice()">
                    <span>Max Price: <span id="max_price_label"><?= $maxPriceFilter ?></span> HUF</span>
                </div>
            </div>
            <input type="submit" class="btn btn-primary w-full">
        </form>
    </div>

    <div class="flex flex-wrap md:w-8/12 mx-auto">
        <?php
        foreach ($cars as $car) {
            if ((empty($search) || stripos($car['brand'], $search) !== false || stripos($car['model'], $search) !== false) &&
                (empty($transmissionFilter) || $car['transmission'] === $transmissionFilter) &&
                (empty($passengersFilter) || $car['passengers'] >= $passengersFilter) &&
                (empty($yearFilter) || $car['year'] >= $yearFilter) &&
                ($car['daily_price_huf'] >= $minPriceFilter && $car['daily_price_huf'] <= $maxPriceFilter)) {
                echo "<div class='md:w-3/12 w-full p-3 block'>
                        <div class='card bg-base-200 shadow-xl'>
                            <div class='card-body items-center text-center'>
                                <h2 class='card-title text-secondary mb-3'>{$car['brand']} {$car['model']}</h2>
                                <img src='{$car['image']}' alt='View details of {$car['brand']} {$car['model']}' style='width: 100%;'>
                                <p>Year: {$car['year']}</p>
                                <p>Transmission: {$car['transmission']}</p>
                                <p>Daily Price: {$car['daily_price_huf']} HUF</p>";

                if ($isAdmin) {
                    echo "<div class='flex justify-center mt-3'>
                            <a href='edit_car.php?car_id={$car['id']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete_car.php?car_id={$car['id']}' onclick='return confirm(\"Are you sure you want to delete this car?\")' class='btn btn-error btn-sm ml-2'>Delete</a>
                          </div>";
                }

                echo "</div></div></div>";
            }
        }
        ?>
    </div>

    <?php if ($isAdmin): ?>
        <div class="text-center mt-5">
            <a href="addcar.php" class="btn btn-success">Add New Car</a>
        </div>
    <?php endif; ?>

    <script src="menu.js"></script>
</body>
</html>
