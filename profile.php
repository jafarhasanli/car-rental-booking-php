<?php
session_start();


if (!isset($_SESSION['username'])) {
    $_SESSION['message'] = "You must be logged in to view your profile.";
    header("Location: login.php");
    exit;
}

$userEmail = $_SESSION['user_email'];
$fullName = $_SESSION['user_full_name'];


$bookings = json_decode(file_get_contents('bookings.json'), true) ?? [];
$cars = json_decode(file_get_contents('cars.json'), true) ?? [];


$userReservations = array_filter($bookings, function ($booking) use ($userEmail) {
    return $booking['user_email'] === $userEmail;
});



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_photo'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true); 
    }

    $filename = uniqid() . '_' . basename($_FILES["profile_photo"]["name"]);    
    $targetFile = $targetDir . $filename;
    $relativePath = $targetDir . $filename; 

    if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $targetFile)) {
        $_SESSION['profile_photo'] = $relativePath; 
    } else {
        $_SESSION['message'] = "Failed to upload profile photo.";
    }
}


$profilePhoto = $_SESSION['profile_photo'] ?? 'default.png'; // Default profile photo

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">

</head>
<body>
    <div class="container mx-auto mt-10 p-5">
        <h1 class="text-3xl font-bold text-center">Welcome, <?= htmlspecialchars($fullName) ?>!</h1>
        <p class="text-center">Email: <?= htmlspecialchars($userEmail) ?></p>

        <!-- Profile Photo Section -->
        <div class="text-center mt-5">
            <img src="<?= htmlspecialchars($profilePhoto) ?>" alt="Profile Photo" width="150" class="rounded-full border">
            <form method="post" enctype="multipart/form-data" class="mt-3">
                <input type="file" name="profile_photo" accept="image/*" class="block mx-auto">
                <button type="submit" class="btn btn-primary mt-2">Upload Photo</button>
            </form>
        </div>

        <!-- Reservation List Section -->
        <div class="mt-10">
            <h2 class="text-2xl font-bold">Your Reservations</h2>
            <?php if (!empty($userReservations)): ?>
                <ul class="mt-3 space-y-3">
                    <?php foreach ($userReservations as $reservation): ?>
                        <?php
                        $carDetails = array_filter($cars, function ($car) use ($reservation) {
                            return $car['id'] == $reservation['car_id'];
                        });
                        $carDetails = reset($carDetails); 
                        ?>
                        <li class="p-4 bg-gray-100 rounded shadow">
                            <img src="<?= htmlspecialchars($carDetails['image']) ?>" alt="Car Image" width="100" class="inline-block mr-4">
                            <span>
                                <strong><?= htmlspecialchars($carDetails['brand'] . ' ' . $carDetails['model']) ?></strong><br>
                                Dates: <?= implode(', ', $reservation['booked_dates']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500">You have no reservations yet.</p>
            <?php endif; ?>
        </div>

        <div class="mt-10 text-center">
            <a href="menu.php" class="btn btn-secondary">Back to Home</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
