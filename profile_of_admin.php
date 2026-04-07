<?php
session_start();


if (!isset($_SESSION['admin_logged_in'])) {
    $_SESSION['message'] = "You must be logged in to view this page.";
    header("Location: admin_login.php");
    exit;
}

// Admin details
$adminEmail = 'admin@ikarrental.hu';
$adminName = 'Administrator';


$bookings = json_decode(file_get_contents('bookings.json'), true) ?? [];
$cars = json_decode(file_get_contents('cars.json'), true) ?? [];

// Handle profile photo upload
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

// Use the uploaded profile photo or a default one
$profilePhoto = $_SESSION['profile_photo'] ?? 'default.png'; // Default profile photo

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.9.0/dist/full.min.css" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <div class="container mx-auto mt-10 p-5">
        <h1 class="text-3xl font-bold text-center">Welcome, <?= htmlspecialchars($adminName) ?>!</h1>
        <p class="text-center">Email: <?= htmlspecialchars($adminEmail) ?></p>

        <!-- Profile Photo Section -->
        <div class="text-center mt-5">
            <img src="<?= htmlspecialchars($profilePhoto) ?>" alt="Profile Photo" width="150" class="rounded-full border">
            <form method="post" enctype="multipart/form-data" class="mt-3">
                <input type="file" name="profile_photo" accept="image/*" class="block mx-auto">
                <button type="submit" class="btn btn-primary mt-2">Upload Photo</button>
            </form>
        </div>

        <div class="mt-10">
            <?php if (!empty($bookings)): ?>
                <ul class="mt-3 space-y-3">
                    <?php foreach ($bookings as $booking): ?>
                        <?php
                        $carDetails = array_filter($cars, function ($car) use ($booking) {
                            return $car['id'] == $booking['car_id'];
                        });
                        $carDetails = reset($carDetails); 
                        ?>
                        <li class="p-4 bg-gray-100 rounded shadow">
                            <img src="<?= htmlspecialchars($carDetails['image']) ?>" alt="Car Image" width="100" class="inline-block mr-4">
                            <span>
                                <strong><?= htmlspecialchars($carDetails['brand'] . ' ' . $carDetails['model']) ?></strong><br>
                                Booked By: <?= htmlspecialchars($booking['user_email']) ?><br>
                                Dates: <?= implode(', ', $booking['booked_dates']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
            <?php endif; ?>
        </div>

        <div class="mt-10 text-center">
            <a href="admin_page.php" class="btn btn-secondary">Back to Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</body>
</html>
