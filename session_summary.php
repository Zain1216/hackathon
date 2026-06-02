<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get parameters from URL
$duration = $_GET['duration'] ?? '00:00:00';
$energy = $_GET['energy'] ?? '0.00';
$cost = $_GET['cost'] ?? '0.00';
$bay_id = $_GET['bay_id'] ?? 'Unknown';

$user_id = $_SESSION['user_id'];

// Fetch user data for display
$stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Charging Session Summary - Campus Charge</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!-- Include the logged-in navbar -->
    <?php include 'logged-in-navbar.php'; ?>

    <main class="container mx-auto px-6 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                    <i class="fas fa-check-circle text-3xl text-green-600"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Charging Session Completed</h1>
                <p class="text-gray-600">Thank you for using Campus Charge, <?php echo htmlspecialchars($user['name']); ?>!</p>
            </div>

            <!-- Summary Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 fade-in">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">Session Summary</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Location -->
                    <div class="bg-blue-50 p-6 rounded-xl">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-map-marker-alt text-blue-600 text-xl mr-3"></i>
                            <h3 class="text-lg font-semibold text-gray-800">Location</h3>
                        </div>
                        <p class="text-2xl font-bold text-blue-700">Bay <?php echo htmlspecialchars($bay_id); ?></p>
                    </div>

                    <!-- Duration -->
                    <div class="bg-purple-50 p-6 rounded-xl">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-clock text-purple-600 text-xl mr-3"></i>
                            <h3 class="text-lg font-semibold text-gray-800">Duration</h3>
                        </div>
                        <p class="text-2xl font-bold text-purple-700"><?php echo htmlspecialchars($duration); ?></p>
                    </div>

                    <!-- Energy -->
                    <div class="bg-yellow-50 p-6 rounded-xl">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-bolt text-yellow-600 text-xl mr-3"></i>
                            <h3 class="text-lg font-semibold text-gray-800">Energy Consumed</h3>
                        </div>
                        <p class="text-2xl font-bold text-yellow-700"><?php echo htmlspecialchars($energy); ?> kWh</p>
                    </div>

                    <!-- Cost -->
                    <div class="bg-green-50 p-6 rounded-xl">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-dollar-sign text-green-600 text-xl mr-3"></i>
                            <h3 class="text-lg font-semibold text-gray-800">Total Cost</h3>
                        </div>
                        <p class="text-2xl font-bold text-green-700">PKR <?php echo htmlspecialchars($cost); ?></p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="student-portal.php" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-home mr-2"></i> Back to Dashboard
                    </a>
                    <button onclick="window.print()" class="inline-flex items-center justify-center px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-print mr-2"></i> Print Receipt
                    </button>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500">
                    Need help? Contact support at <a href="mailto:support@campuscharge.edu" class="text-blue-600 hover:underline">support@campuscharge.edu</a>
                </p>
            </div>
        </div>
    </main>
</body>
</html>
