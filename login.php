<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studentId = $_POST['studentId'];
    $password = $_POST['password'];

    // Fetch user from database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$studentId]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: student-portal.php');
        exit;
    } else {
        $error = "Invalid Student ID or Password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Charge - Student Portal</title>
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
            background-color: #f1f5f9; /* bg-slate-100 */
        }
        /* Custom animation for live data */
        @keyframes pulse-green {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
        .live-dot {
            animation: pulse-green 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<!-- Header -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<body class="font-sans bg-gray-50">
  <!-- Navbar -->
   <div id="navbar-container"></div>
  <script>
    $(function () {
      $("#navbar-container").load("navbar.php");
    });
  </script>


<body class="min-h-screen">



    <!-- Login Section (New) -->
    <section id="loginSection" class="container mx-auto px-6 py-12">
        <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10">
            <h2 class="text-3xl font-semibold text-gray-800 mb-6 text-center">Student Portal Login</h2>

            <form method="POST" class="space-y-5">
                <div>
                    <label for="studentId" class="block text-md font-medium text-gray-700 mb-2">Student ID</label>
                    <input type="text" id="studentId" name="studentId" placeholder="e.g., 12345" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition" required>
                </div>
                <div>
                    <label for="password" class="block text-md font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition" required>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white font-bold text-lg py-3 px-6 rounded-lg shadow-md hover:bg-green-700 transition duration-300">
                    Login
                </button>

                <?php if (isset($error)): ?>
                    <p class="text-red-600 text-center"><?php echo $error; ?></p>
                <?php endif; ?>

            </form>
        </div>
    </section>
