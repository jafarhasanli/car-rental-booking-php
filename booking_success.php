<!DOCTYPE html>
<html lang="en" data-theme="<?= $_GET['theme'] ?? 'default' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="booking_success.css"> 

</head>
<body>
    <div class="container">
        <img src="<?= $_SESSION['car_image'] ?>" alt="Car Image">
        <div class="alert alert-success">
            <span><?= $_SESSION['message'] ?></span>
        </div>
        <p>Booking Dates: <?= implode(', ', $_SESSION['day_list']) ?></p>
        <p>Total Days: <?= count($_SESSION['day_list']) ?></p>
        <p>Total Price: <?= number_format($total_price, 2) ?> HUF</p>
        <a href="menu.php" class="btn btn-primary">Return to Home</a>
    </div>
</body>
</html>
