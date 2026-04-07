<!DOCTYPE html>
<html lang="en" data-theme="<?= $_GET['theme'] ?? 'default' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Booking Failure</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="booking_failure.css"> 

</head>
<body>
    <div class="container">
        <img src="<?= $_SESSION['car_image'] ?>" alt="Car Image">
        <div class="alert alert-error">
            <span><?= $_SESSION['message'] ?? "An error occurred. Please try again." ?></span>
        </div>
        <p>Attempted Booking Dates: <?= implode(', ', $_SESSION['day_list'] ?? []) ?></p>
        <p><?= $_SESSION['car_brand'] ?>, <?= $_SESSION['car_model'] ?> is not available in the specified time interval. Try changing the interval or car.</p>
        <a href="menu.php" class="btn btn-primary">Return to Home</a>
    </div>
</body>
</html>
