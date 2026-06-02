<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Initialize variables to avoid undefined warnings
$hub = '';
$timer = '00:00:00';
$energy = 0.00;
$cost = 0.00;

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch current charging session if any
$stmt = $pdo->prepare("SELECT cs.*, pb.id as bay_id FROM charging_sessions cs JOIN parking_bays pb ON cs.bay_id = pb.id WHERE cs.user_id = ? AND cs.status = 'active'");
$stmt->execute([$user_id]);
$current_session = $stmt->fetch();

if ($current_session) {
    $hub = $current_session['bay_id'];

    // Calculate real-time energy and cost based on elapsed time
    $start_time = strtotime($current_session['start_time']);
    $current_time = time();
    $elapsed_seconds = max(0, $current_time - $start_time); // Ensure non-negative
    $elapsed_hours = $elapsed_seconds / 3600; // Convert to hours

    // Assume 20 kWh per hour charging rate
    $charging_rate_kwh_per_hour = 20;
    $energy = $current_session['energy'] + ($elapsed_hours * $charging_rate_kwh_per_hour);

    // Assume 20 PKR per kWh
    $cost_per_kwh = 20;
    $cost = $energy * $cost_per_kwh;

    // Calculate timer in HH:MM:SS format
    $hours = floor($elapsed_seconds / 3600);
    $minutes = floor(($elapsed_seconds % 3600) / 60);
    $seconds = $elapsed_seconds % 60;
    $timer = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

    $current_session['energy'] = round($energy, 2);
    $current_session['cost'] = round($cost, 2);
    $current_session['timer'] = $timer;
}

// Fetch recent transactions
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY date DESC LIMIT 5");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();

// Prepare data for JS
$user_js = json_encode([
    'id' => $user['id'],
    'name' => $user['name'],
    'balance' => $user['balance'],
    'currentSession' => $current_session ? [
        'hub' => $current_session['bay_id'],
        'timer' => $current_session['timer'],
        'energy' => $current_session['energy'],
        'cost' => $current_session['cost'],
        'start_time' => $current_session['start_time']
    ] : null,
    'activity' => array_map(function($t) {
        return [
            'desc' => $t['description'],
            'date' => date('M d', strtotime($t['date'])),
            'amount' => $t['amount'],
            'type' => $t['type']
        ];
    }, $transactions)
]);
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
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<body class="font-sans bg-gray-50">
    <!-- Include the logged-in navbar -->
    <?php include 'logged-in-navbar.php'; ?>

    <main class="container mx-auto px-6 py-8">

<!-- Student Dashboard View -->
        <section id="dashboardView" class=" fade-in">
            <!-- Welcome Message -->
            <h2 id="welcomeMessage" class="text-3xl font-bold text-gray-800 mb-6">Welcome, Student!</h2>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Content (Left) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Live Charging Status (NEW) -->
                    <div id="liveStatusCard" class="bg-blue-800 text-white p-6 rounded-2xl shadow-lg">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-2xl font-semibold">Live Charging Status</h3>
                            <span class="flex items-center text-lg text-green-300" id="chargingStatus">
                                <i class="fas fa-bolt fa-fw mr-2 animate-pulse"></i> Charging
                            </span>
                        </div>
                        
                       <div class="grid grid-cols-4 gap-4 text-center">
    <div>
        <p class="text-sm font-medium text-blue-200 uppercase">Location (Hub)</p>
        <p id="liveHub" class="text-2xl font-bold"><?= $hub ?></p>
    </div>
    <div>
        <p class="text-sm font-medium text-blue-200 uppercase">Timer</p>
        <p id="liveTimer" class="text-2xl font-bold"><?= $timer ?></p>
    </div>
    <div>
        <p class="text-sm font-medium text-blue-200 uppercase">Energy</p>
        <p id="liveEnergy" class="text-2xl font-bold"><?= number_format($energy, 2) ?> kWh</p>
    </div>
    <div>
        <p class="text-sm font-medium text-blue-200 uppercase">Current Cost</p>
        <p id="liveCost" class="text-2xl font-bold">PKR <?= number_format(max(0, $cost), 2) ?></p>
    </div>
</div>

                        <!-- Stop Button -->
                        <div class="mt-6 text-center">
                            <button id="stopChargingBtn" class="bg-red-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-red-700 transition duration-300">
                                <i class="fas fa-stop mr-2"></i> Stop Charging
                            </button>
                        </div>


                    </div>
                    
                    <!-- No Charging Status (Alternative) -->
                     <div id="noStatusCard" class="bg-white p-6 rounded-2xl shadow-lg text-center hidden">
                        <i class="fas fa-parking fa-3x text-gray-400 mb-4"></i>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Not Currently Charging</h3>
                        <p class="text-gray-600 mb-6">Find an available spot to start a session.</p>
                    </div>

                    <!-- Main Action Card -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Ready to Park?</h3>
                        <p class="text-gray-600 mb-6">Find an available charging spot in the parking lot.</p>
                        <a href="parking-map.php" 
   class="w-full md:w-auto bg-green-600 text-white font-bold text-lg py-4 px-10 rounded-lg shadow-md hover:bg-green-700 transition duration-300 transform hover:scale-105 inline-block text-center">
   <i class="fas fa-parking mr-2"></i> View Live Parking Map
</a>

                    </div>
                </div>

                <!-- Side Column (Right) -->
                <div class="space-y-6">
                    <!-- Balance Card -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <p class="text-sm font-medium text-gray-500">Current Balance</p>
                        <div class="flex items-center justify-between mt-2">
                            <p id="studentBalance" class="text-4xl font-bold text-green-700">PKR <?php echo number_format($user['balance'], 2); ?></p>
                            <button class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-plus-circle mr-2"></i>Top Up
                            </button>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Activity</h3>
                        <ul id="recentActivityList" class="space-y-4">
                            <!-- JS will populate this -->
                        </ul>
                    </div>
                </div>
            </div>
        </section>


        <!-- Parking Grid View (Initially Hidden) -->
        <section id="parkingView" class="hidden fade-in">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold text-gray-800">Parking Availability</h2>
                <button id="backToDashboardButton" class="text-sm font-medium text-gray-600 hover:text-green-700">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
                </button>
            </div>
            
            <div id="legend" class="flex flex-wrap justify-center gap-4 mb-6">
                <div class="flex items-center"><span class="w-5 h-5 bg-green-100 border-2 border-green-500 rounded-md mr-2"></span> Available</div>
                <div class="flex items-center"><span class="w-5 h-5 bg-yellow-100 border-2 border-yellow-500 rounded-md mr-2"></span> Charging</div>
                <div class="flex items-center"><span class="w-5 h-5 bg-red-100 border-2 border-red-500 rounded-md mr-2"></span> Out of Order</div>
                <div class="flex items-center"><span class="w-5 h-5 bg-blue-100 border-2 border-blue-500 rounded-md mr-2"></span> Reserved</div>
            </div>

            <div id="parkingGrid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <!-- Parking bays will be generated by JS -->
            </div>
        </section>

    </main>

    <!-- JavaScript Logic -->
    <script>
        // --- DATA FROM PHP ---
        let student = <?php echo $user_js; ?>;

        // Battery API variables
        let battery = null;
        let chargingInterval = null;
        let connectedBayId = null;

        // --- DOM Elements ---
        const dashboardView = document.getElementById('dashboardView');
        const parkingView = document.getElementById('parkingView');

        const parkingGrid = document.getElementById('parkingGrid');

        const welcomeMessage = document.getElementById('welcomeMessage');
        const studentBalance = document.getElementById('studentBalance');
        const backToDashboardButton = document.getElementById('backToDashboardButton');
        const recentActivityList = document.getElementById('recentActivityList');

        // New Live Status Elements
        const liveStatusCard = document.getElementById('liveStatusCard');
        const noStatusCard = document.getElementById('noStatusCard');
        const liveHub = document.getElementById('liveHub');
        const liveTimer = document.getElementById('liveTimer');
        const liveEnergy = document.getElementById('liveEnergy');
        const liveCost = document.getElementById('liveCost');
        const stopChargingBtn = document.getElementById('stopChargingBtn');


        let liveSessionInterval = null; // To store the live session update interval
        let localTimerInterval = null; // To store the local timer update interval

        // --- Event Listeners ---
        stopChargingBtn.addEventListener('click', function() {
            if (student.currentSession) {
                stopCharging(student.currentSession.hub);
            }
        });
        backToDashboardButton.addEventListener('click', showDashboard);

        // --- APP LOGIC ---

        function renderDashboard(student) {
            // Personalize welcome
            welcomeMessage.textContent = `Welcome, ${student.name}!`;

            // Render Balance
            let balance = parseFloat(student.balance);
            let balanceColor = balance >= 0 ? 'text-green-700' : 'text-red-600';
            studentBalance.className = `text-4xl font-bold ${balanceColor}`;
            studentBalance.textContent = `PKR ${balance.toFixed(2)}`;

            // Render Live Status
            if (student.currentSession) {
                liveStatusCard.classList.remove('hidden');
                noStatusCard.classList.add('hidden');
                stopChargingBtn.classList.remove('hidden'); // Show stop button

                // Start fetching live session data
                let session = student.currentSession;
                liveHub.textContent = session.hub;

                // Clear any old intervals
                if (liveSessionInterval) clearInterval(liveSessionInterval);
                if (localTimerInterval) clearInterval(localTimerInterval);

                // Function to update local timer, energy, cost every second
                function updateLocalTimer() {
                    if (!student.currentSession) return;
                    const startTime = new Date(student.currentSession.start_time).getTime();
                    if (isNaN(startTime)) return;
                    const now = new Date().getTime();
                    const elapsedMs = now - startTime;
                    if (elapsedMs < 0) return;
                    const elapsedSeconds = Math.max(0, Math.floor(elapsedMs / 1000)); // Ensure non-negative
                    const elapsedHours = elapsedSeconds / 3600;

                    // Calculate timer in HH:MM:SS
                    const hours = Math.floor(elapsedSeconds / 3600);
                    const minutes = Math.floor((elapsedSeconds % 3600) / 60);
                    const seconds = elapsedSeconds % 60;
                    const timerStr = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                    // Calculate energy: 20 kWh per hour
                    const energy = elapsedHours * 20;

                    // Calculate cost: 20 PKR per kWh
                    const cost = energy * 20;

                    // Update display
                    liveTimer.textContent = timerStr;
                    liveEnergy.textContent = `${energy.toFixed(2)} kWh`;
                    liveCost.textContent = `PKR ${cost.toFixed(2)}`;
                }

                // Function to fetch and update live session data
                function updateLiveSession() {
                    fetchCurrentSession();
                }

                // Start local timer update every 1 second
                localTimerInterval = setInterval(updateLocalTimer, 1000);

                // Start interval to fetch live data every 5 seconds
                liveSessionInterval = setInterval(updateLiveSession, 5000);

                // Initial updates
                updateLocalTimer();

            } else {
                // Not charging
                liveStatusCard.classList.add('hidden');
                noStatusCard.classList.remove('hidden');
                stopChargingBtn.classList.add('hidden'); // Hide stop button
                if (liveSessionInterval) clearInterval(liveSessionInterval);
                if (localTimerInterval) clearInterval(localTimerInterval);
            }

            // Render Activity
            recentActivityList.innerHTML = '';
            student.activity.forEach(act => {
                const li = document.createElement('li');
                li.className = 'flex justify-between items-center';
                let amountColor = act.type === 'credit' ? 'text-green-600' : 'text-red-600';
                let amount = act.type === 'credit' ? `+ ${act.amount}` : `${Math.abs(act.amount)}`;

                li.innerHTML = `
                    <div>
                        <p class="font-medium text-gray-700">${act.desc}</p>
                        <p class="text-sm text-gray-500">${act.date}</p>
                    </div>
                    <span class="font-bold ${amountColor}">${amount} PKR</span>
                `;
                recentActivityList.appendChild(li);
            });
        }

        // Initialize dashboard on load
        renderDashboard(student);

        // Set up periodic balance updates for live display
        setInterval(fetchBalance, 5000); // Update every 5 seconds

        function showDashboard() {
            parkingView.classList.add('hidden');
            dashboardView.classList.remove('hidden');
        }

        function showParking() {
            dashboardView.classList.add('hidden');
            parkingView.classList.remove('hidden');
        }

        function renderParkingGrid() {
            parkingGrid.innerHTML = ''; // Clear existing grid

            parkingBays.forEach(bay => {
                let statusClass = '';
                let icon = '';
                let details = '';
                let button = '';

                switch (bay.status) {
                    case 'available':
                        statusClass = 'bg-green-100 border-green-500';
                        icon = '<i class="fas fa-check-circle fa-2x text-green-600"></i>';
                        details = '<p class="font-semibold text-green-700">Available</p>';
                        button = `<button class="reserve-btn w-full mt-3 bg-green-600 text-white text-xs py-1 px-2 rounded-md hover:bg-green-700" data-bay-id="${bay.id}">Reserve Now</button>`;
                        break;
                    case 'charging':
                        let userText = bay.user_id === student.id ? '(Your Car)' : ''; // Personalize
                        statusClass = 'bg-yellow-100 border-yellow-500';
                        icon = '<i class="fas fa-bolt fa-2x text-yellow-600"></i>';
                        details = `<p class="font-semibold text-yellow-700">Charging ${userText}</p>`;
                        if (bay.user_id === student.id) {
                            button = `<button class="stop-charging-btn w-full mt-3 bg-red-600 text-white text-xs py-1 px-2 rounded-md hover:bg-red-700" data-bay-id="${bay.id}">Stop Charging</button>`;
                        } else {
                            button = '<button class="w-full mt-3 bg-gray-400 text-white text-xs py-1 px-2 rounded-md cursor-not-allowed" disabled>In Use</button>';
                        }
                        break;
                    case 'unavailable':
                        statusClass = 'bg-red-100 border-red-500';
                        icon = '<i class="fas fa-times-circle fa-2x text-red-600"></i>';
                        details = '<p class="font-semibold text-red-700">Out of Order</p>';
                        button = '<button class="w-full mt-3 bg-gray-400 text-white text-xs py-1 px-2 rounded-md cursor-not-allowed" disabled>Unavailable</button>';
                        break;
                    case 'reserved':
                        statusClass = 'bg-blue-100 border-blue-500';
                        icon = '<i class="fas fa-clock fa-2x text-blue-600"></i>';
                        details = '<p class="font-semibold text-blue-700">Reserved</p>';
                        if (bay.user_id === student.id) {
                            button = `<button class="connect-btn w-full mt-3 bg-purple-600 text-white text-xs py-1 px-2 rounded-md hover:bg-purple-700" data-bay-id="${bay.id}">Connect</button>`;
                        } else {
                            button = '<button class="w-full mt-3 bg-gray-400 text-white text-xs py-1 px-2 rounded-md cursor-not-allowed" disabled>Reserved</button>';
                        }
                        break;
                }

                const bayHtml = `
                    <div class="bay p-4 rounded-lg border-2 text-center ${statusClass}">
                        <h4 class="font-bold text-lg text-gray-800 mb-2">${bay.id}</h4>
                        ${icon}
                        <div class="mt-2 h-10">
                            ${details}
                        </div>
                        ${button}
                    </div>
                `;
                parkingGrid.innerHTML += bayHtml;
            });

            // Add event listeners to reserve buttons
            document.querySelectorAll('.reserve-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const bayId = this.getAttribute('data-bay-id');
                    reserveParking(bayId);
                });
            });

            // Add event listeners to connect buttons
            document.querySelectorAll('.connect-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const bayId = this.getAttribute('data-bay-id');
                    connectParking(bayId);
                });
            });

            // Add event listeners to stop charging buttons
            document.querySelectorAll('.stop-charging-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const bayId = this.getAttribute('data-bay-id');
                    stopCharging(bayId);
                });
            });
        }

        function reserveParking(bayId) {
            if (!confirm(`Reserve parking bay ${bayId} for PKR 10.00?`)) {
                return;
            }

            fetch('reserve_parking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `bay_id=${encodeURIComponent(bayId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    // Refresh parking bays data
                    fetchParkingBays();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while reserving the parking bay.');
            });
        }

        function fetchParkingBays() {
            fetch('fetch_parking_bays.php') // Assuming a new endpoint to fetch updated bays
                .then(response => response.json())
                .then(data => {
                    parkingBays = data;
                    renderParkingGrid();
                    // Fetch updated balance from server
                    fetchBalance();
                })
                .catch(error => {
                    console.error('Error fetching parking bays:', error);
                });
        }

        function fetchBalance() {
            fetch('get_balance.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        student.balance = parseFloat(data.balance);
                        renderDashboard(student);
                    } else {
                        console.error('Error fetching balance:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error fetching balance:', error);
                });
        }

        function fetchCurrentSession() {
            fetch('get_current_session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.session) {
                            student.currentSession = data.session;
                        } else {
                            student.currentSession = null;
                        }
                        renderDashboard(student);
                    } else {
                        console.error('Error fetching session:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Error fetching session:', error);
                });
        }

        // Battery API and Charging Logic
        async function initBattery() {
            if ('getBattery' in navigator) {
                try {
                    battery = await navigator.getBattery();
                    console.log('Battery API supported');

                    // Listen for charging change
                    battery.addEventListener('chargingchange', handleChargingChange);
                    // Check initial state
                    handleChargingChange();
                } catch (error) {
                    console.error('Battery API error:', error);
                }
            } else {
                console.log('Battery API not supported');
            }
        }

        function handleChargingChange() {
            if (!connectedBayId) return;

            if (battery.charging) {
                console.log('Phone is charging');
                // Phone is charging, ensure status is 'charging'
                // This is handled by the server when starting
            } else {
                console.log('Phone is not charging, stopping session');
                // Phone stopped charging, stop the session
                stopCharging(connectedBayId);
            }
        }

        function connectParking(bayId) {
            if (!confirm(`Connect to parking bay ${bayId}? This will start charging when your phone is plugged in.`)) {
                return;
            }

            fetch('start_charging.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `bay_id=${encodeURIComponent(bayId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    connectedBayId = bayId;
                    // Initialize battery monitoring
                    initBattery();
                    // Redirect to student portal to show live status
                    window.location.href = 'student-portal.php';
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while connecting to the parking bay.');
            });
        }

        function stopCharging(bayId) {
            fetch('stop_charging.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `bay_id=${encodeURIComponent(bayId)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to session summary page with parameters
                    const params = new URLSearchParams({
                        duration: data.duration,
                        energy: data.energy.toFixed(2),
                        cost: data.cost.toFixed(2),
                        bay_id: data.bay_id
                    });
                    window.location.href = `session_summary.php?${params.toString()}`;
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while stopping the charging session.');
            });
        }

        // Initialize battery on page load
        initBattery();

    </script>
</body>
</html>