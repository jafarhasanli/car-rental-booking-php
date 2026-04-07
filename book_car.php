<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Car - iKarRental</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css">
    <link rel="stylesheet" href="book_car.css"> 
    
</head>
<body>
    <div class="container mx-auto mt-10 p-5">
        <div class="card">
            <div class="header">
                <h1>Book Your Car</h1>
            </div>

            <?php
            $car_id = $_GET['car_id'] ?? 0; 
            $bookedDates = getBookedDates($car_id); 

            function getBookedDates($car_id) {
                $jsonData = file_get_contents('bookings.json');
                if ($jsonData === false) {
                    die("There is no JSON file.");
                }

                $bookings = json_decode($jsonData, true);
                if ($bookings === null) {
                    die("Error decoding bookings data.");
                }

                foreach ($bookings as $booking) {
                    if ($booking['car_id'] == $car_id) {
                        return $booking['booked_dates'];
                    }
                }
                return []; 
            }
            ?>

            <div class="form-container">
                <!-- Booked Dates Section -->
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-700">Booked Dates</h2>
                    <?php if (empty($bookedDates)): ?>
                        <p class="text-gray-500">No bookings found for this car.</p>
                    <?php else: ?>
                        <ul class="booked-dates">
                            <?php foreach ($bookedDates as $date): ?>
                                <li><?= htmlspecialchars($date) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Booking Form -->
                <form action="process_booking.php" method="post">
                    <input type="hidden" name="car_id" value="<?= htmlspecialchars($car_id) ?>">
                    <div class="form-control mb-4">
                        <label for="start_date" class="label">
                            <span class="label-text font-medium text-gray-600">Start Date</span>
                        </label>
                        <input 
                            type="date" 
                            id="start_date" 
                            name="start_date" 
                            required 
                            class="input input-bordered w-full">
                    </div>
                    <div class="form-control mb-4">
                        <label for="end_date" class="label">
                            <span class="label-text font-medium text-gray-600">End Date</span>
                        </label>
                        <input 
                            type="date" 
                            id="end_date" 
                            name="end_date" 
                            required 
                            class="input input-bordered w-full">
                    </div>
                    <button type="submit" class="btn btn-primary">Confirm Booking</button>
                </form>

                <a href="car_detail.php?car_id=<?= htmlspecialchars($car_id) ?>" class="back-btn">Go Back</a>
            </div>
        </div>
    </div>
</body>
</html>
