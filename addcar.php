<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Car - iKarRental</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet">
    <link rel="stylesheet" href="addcar.css"> 


</head>
<body class="bg-gray-100">
    <div class="container mx-auto mt-10 p-5 bg-white shadow-lg rounded-lg">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-8">Add a New Car</h1>
        <form action="process_add_car.php" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="form-control">
                <label for="brand" class="label">
                    <span class="label-text">Brand</span>
                </label>
                <input type="text" id="brand" name="brand" class="input input-bordered w-full" placeholder="Enter car brand" required>
            </div>

            <div class="form-control">
                <label for="model" class="label">
                    <span class="label-text">Model</span>
                </label>
                <input type="text" id="model" name="model" class="input input-bordered w-full" placeholder="Enter car model" required>
            </div>

            <div class="form-control">
                <label for="year" class="label">
                    <span class="label-text">Year</span>
                </label>
                <input type="number" id="year" name="year" class="input input-bordered w-full" placeholder="Enter manufacturing year" min="1900" max="2025" required>
            </div>

            <div class="form-control">
                <label for="transmission" class="label">
                    <span class="label-text">Transmission</span>
                </label>
                <select id="transmission" name="transmission" class="select select-bordered w-full" required>
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                </select>
            </div>

            <div class="form-control">
                <label for="fuel_type" class="label">
                    <span class="label-text">Fuel Type</span>
                </label>
                <select id="fuel_type" name="fuel_type" class="select select-bordered w-full" required>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
            </div>

            <div class="form-control">
                <label for="passengers" class="label">
                    <span class="label-text">Number of Passengers</span>
                </label>
                <input type="number" id="passengers" name="passengers" class="input input-bordered w-full" placeholder="Enter maximum passengers" min="1" required>
            </div>

            <div class="form-control">
                <label for="daily_price_huf" class="label">
                    <span class="label-text">Daily Price (HUF)</span>
                </label>
                <input type="number" id="daily_price_huf" name="daily_price_huf" class="input input-bordered w-full" placeholder="Enter daily rental price" min="1" required>
            </div>

            <div class="form-control">
                <label for="image" class="label">
                    <span class="label-text">Car Image (URL)</span>
                </label>
                <input type="url" id="image" name="image" class="input input-bordered w-full" placeholder="Enter image URL (optional)">
            </div>

            <div class="form-control">
                <button type="submit" class="button w-full">Add Car</button>
            </div>
        </form>
    </div>
</body>
</html>
