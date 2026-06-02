<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Charge - Home</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e5e4a 100%);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
        .fade-in-fast {
            animation: fadeIn 0.5s ease-out forwards;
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
<body class="text-gray-800">

   
    

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero-gradient text-white pt-20 pb-28">
            <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
                <!-- Hero Text -->
                <div class="text-center md:text-left fade-in">
                    <h2 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                        Charge Your Future.
                        <br>
                        Park in the Shade.
                    </h2>
                    <p class="text-xl font-light text-gray-200 mb-8">
                        Welcome to your university's smart solar-powered EV charging network. Find a spot, charge your vehicle, and help build a greener campus.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="login.php" class="w-full sm:w-auto bg-white text-green-700 font-bold text-lg py-3 px-8 rounded-lg shadow-md hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                            Find a Spot Now
                        </a>
                        <a href="#how-it-works" class="w-full sm:w-auto bg-transparent text-white border-2 border-white font-bold text-lg py-3 px-8 rounded-lg hover:bg-white hover:text-green-700 transition duration-300">
                            Learn More
                        </a>
                    </div>
                </div>
                <!-- Hero Image -->
                <div class="fade-in-fast">
                    <img src="asset/parking image.png" alt="Solar Canopy Parking Lot" class="rounded-2xl shadow-xl mx-auto">
                    <p class="text-center text-sm text-gray-300 mt-2 italic">A rendering of the solar canopy design.</p>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">How It Works</h2>
                <p class="text-lg text-gray-600 mb-12 max-w-2xl mx-auto">It's as easy as 1, 2, 3.</p>
                <div class="grid md:grid-cols-3 gap-10">
                    <!-- Step 1 -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg fade-in" style="animation-delay: 0.2s;">
                        <div class="bg-green-100 text-green-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h3 class="text-2xl font-semibold mb-3">1. Find a Spot</h3>
                        <p class="text-gray-600">Login to the Student Portal to see a live map of all available charging bays.</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg fade-in" style="animation-delay: 0.4s;">
                        <div class="bg-green-100 text-green-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-bolt fa-3x"></i>
                        </div>
                        <h3 class="text-2xl font-semibold mb-3">2. Park & Charge</h3>
                        <p class="text-gray-600">Park your bike or car under the solar shelter and plug in. Charging starts automatically.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg fade-in" style="animation-delay: 0.6s;">
                        <div class="bg-green-100 text-green-700 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-motorcycle fa-3x"></i>
                        </div>
                        <h3 class="text-2xl font-semibold mb-3">3. Go to Class</h3>
                        <p class="text-gray-600">Your account is billed automatically. Go to your class knowing you're using 100% clean energy.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-gray-800 mb-12 text-center">A Smart Solution for Everyone</h2>
                <div class="grid md:grid-cols-3 gap-10">
                    <!-- For Students -->
                    <div class="text-center p-6">
                        <i class="fas fa-user-graduate fa-3x text-green-600 mb-4"></i>
                        <h3 class="text-2xl font-semibold mb-3">For Students</h3>
                        <p class="text-gray-600">Find available spots, check your balance, and charge your bike or car hassle-free. All while your vehicle is protected from the sun.</p>
                    </div>
                    <!-- For University -->
                    <div class="text-center p-6">
                        <i class="fas fa-building-columns fa-3x text-blue-800 mb-4"></i>
                        <h3 class="text-2xl font-semibold mb-3">For the University</h3>
                        <p class="text-gray-600">Meet sustainability goals, reduce the campus electricity bill, and offer a world-class "Smart Campus" feature to students and faculty.</p>
                    </div>
                    <!-- For the Planet -->
                    <div class="text-center p-6">
                        <i class="fas fa-leaf fa-3x text-yellow-500 mb-4"></i>
                        <h3 class="text-2xl font-semibold mb-3">For the Planet</h3>
                        <p class="text-gray-600">Our shelters run 100% on clean solar energy. Every charge reduces our campus carbon footprint and promotes green innovation.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-10">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2025 Campus Charge - A Hackathon 2025 Project</p>
            <p class="text-sm text-gray-500 mt-2">Team Green Campus</p>
        </div>
    </footer>

</body>
</html>
