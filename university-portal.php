<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Charge - Financial Admin</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9; /* bg-slate-100 */
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-blue-800">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i> Campus Charge
            </h1>
            <div>
                <span class="text-lg font-semibold text-gray-700">Financial Admin Portal</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8">

        <!-- KPI Cards Section -->
        <section id="kpiCards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card: Total Revenue (Month) -->
            <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
                <div class="bg-green-100 p-4 rounded-full">
                    <i class="fas fa-wallet fa-2x text-green-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Revenue (Month)</p>
                    <p id="totalRevenueMonth" class="text-3xl font-bold text-gray-800">PKR 0</p>
                </div>
            </div>

            <!-- Card: Total Revenue (Today) -->
            <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
                <div class="bg-blue-100 p-4 rounded-full">
                    <i class="fas fa-calendar-day fa-2x text-blue-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Revenue (Today)</p>
                    <p id="totalRevenueToday" class="text-3xl font-bold text-gray-800">PKR 0</p>
                </div>
            </div>

            <!-- Card: Total Charges (Today) -->
            <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
                <div class="bg-yellow-100 p-4 rounded-full">
                    <i class="fas fa-bolt fa-2x text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Charges (Today)</p>
                    <p id="totalChargesToday" class="text-3xl font-bold text-gray-800">0</p>
                </div>
            </div>

            <!-- Card: Pending Payments -->
            <div class="bg-white p-6 rounded-2xl shadow-lg flex items-center space-x-4">
                <div class="bg-red-100 p-4 rounded-full">
                    <i class="fas fa-exclamation-triangle fa-2x text-red-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending Balances</p>
                    <p id="totalPending" class="text-3xl font-bold text-red-600">PKR 0</p>
                </div>
            </div>
        </section>

        <!-- Charts and Reports Section -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Left: Revenue Chart -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Weekly Revenue</h3>
                <canvas id="revenueChart" height="150"></canvas>
            </div>

            <!-- Right: Top Pending Balances -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Top Unpaid Balances</h3>
                <ul id="pendingList" class="space-y-4">
                    <!-- JS will populate this -->
                </ul>
            </div>
        </section>

        <!-- Student Payment Management Section -->
        <section class="bg-white p-6 md:p-8 rounded-2xl shadow-lg">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Student Payment Management</h2>

            <!-- Search Bar -->
            <div class="mb-6">
                <label for="searchInput" class="block text-md font-medium text-gray-700 mb-2">Search by Student ID or Name</label>
                <input type="text" id="searchInput" placeholder="e.g., 12345 or Ali Ahmed" class="w-full p-3 text-lg border-2 border-gray-300 rounded-lg focus:border-blue-600 focus:ring-2 focus:ring-blue-200 transition">
            </div>

            <!-- Student Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance (PKR)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- JS will populate this -->
                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <!-- JavaScript Logic -->
    <script>
        // --- MOCK DATA ---
        // Simulating a database of students
        const mockStudents = [
            { id: '12345', name: 'Ali Ahmed', balance: -150 }, // Pending
            { id: '67890', name: 'Fatima Khan', balance: 500 }, // Credit
            { id: '10112', name: 'Bilal Hassan', balance: 0 },
            { id: '13141', name: 'Ayesha Malik', balance: -50 }, // Pending
            { id: '51617', name: 'Usman Tariq', balance: 200 }, // Credit
            { id: '18192', name: 'Sana Javed', balance: -300 }, // Pending
            { id: '02122', name: 'Fahad Mirza', balance: 0 },
            { id: '23242', name: 'Zainab Ansari', balance: -75 }, // Pending
            { id: '52627', name: 'Imran Shah', balance: 1000 }, // Credit
            { id: '28293', name: 'Hira Abbasi', balance: 0 },
        ];

        // Simulating daily data
        const revenueToday = 4500;
        const chargesToday = 90;
        const revenueChartData = [3500, 4200, 4000, 4500, 4300, 5000, 4800];
        const revenueChartLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        // --- DOM Elements ---
        const totalRevenueMonthEl = document.getElementById('totalRevenueMonth');
        const totalRevenueTodayEl = document.getElementById('totalRevenueToday');
        const totalChargesTodayEl = document.getElementById('totalChargesToday');
        const totalPendingEl = document.getElementById('totalPending');
        const pendingListEl = document.getElementById('pendingList');
        const studentTableBodyEl = document.getElementById('studentTableBody');
        const searchInputEl = document.getElementById('searchInput');

        // --- INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', () => {
            renderKPIs();
            renderRevenueChart();
            renderStudentTable(mockStudents); // Render initial full list
            renderPendingList();

            // Add search listener
            searchInputEl.addEventListener('input', handleSearch);
        });

        // --- RENDER FUNCTIONS ---
        function renderKPIs() {
            // Calculate totals from mock data
            const totalPending = mockStudents
                .filter(s => s.balance < 0)
                .reduce((sum, s) => sum + s.balance, 0);
            
            const totalRevenueMonth = revenueChartData.reduce((sum, val) => sum + val, 0) * 4; // Mock 4 weeks

            // Formatters
            const PKR_Formatter = (val) => `PKR ${new Intl.NumberFormat('en-PK').format(val)}`;

            totalRevenueMonthEl.textContent = PKR_Formatter(totalRevenueMonth);
            totalRevenueTodayEl.textContent = PKR_Formatter(revenueToday);
            totalChargesTodayEl.textContent = chargesToday;
            totalPendingEl.textContent = PKR_Formatter(Math.abs(totalPending));
        }

        function renderRevenueChart() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: revenueChartLabels,
                    datasets: [{
                        label: 'Revenue (PKR)',
                        data: revenueChartData,
                        backgroundColor: 'rgba(22, 163, 74, 0.1)',
                        borderColor: 'rgba(22, 163, 74, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        function renderPendingList() {
            pendingListEl.innerHTML = ''; // Clear list
            const topPending = mockStudents
                .filter(s => s.balance < 0)
                .sort((a, b) => a.balance - b.balance) // Sort by most negative
                .slice(0, 5); // Get top 5

            if (topPending.length === 0) {
                pendingListEl.innerHTML = '<p class="text-gray-500">No pending balances.</p>';
                return;
            }

            topPending.forEach(student => {
                const li = document.createElement('li');
                li.className = 'flex justify-between items-center';
                li.innerHTML = `
                    <div>
                        <p class="font-medium text-gray-800">${student.name} (ID: ${student.id})</p>
                        <p class="text-sm text-red-600 font-bold">Balance: ${student.balance} PKR</p>
                    </div>
                    <button class="text-xs bg-blue-500 text-white py-1 px-2 rounded-md hover:bg-blue-600">
                        Reminder
                    </button>
                `;
                pendingListEl.appendChild(li);
            });
        }

        function renderStudentTable(students) {
            studentTableBodyEl.innerHTML = ''; // Clear table

            if (students.length === 0) {
                studentTableBodyEl.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-gray-500">No students found.</td></tr>';
                return;
            }

            students.forEach(student => {
                let status, balanceColor;
                if (student.balance < 0) {
                    status = '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Pending</span>';
                    balanceColor = 'text-red-600 font-bold';
                } else if (student.balance > 0) {
                    status = '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Credit</span>';
                    balanceColor = 'text-green-600 font-medium';
                } else {
                    status = '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Paid</span>';
                    balanceColor = 'text-gray-700';
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">${student.id}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm text-gray-700">${student.name}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm ${balanceColor}">${student.balance} PKR</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        ${status}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-blue-600 hover:text-blue-800">Send Reminder</button>
                    </td>
                `;
                studentTableBodyEl.appendChild(tr);
            });
        }

        // --- INTERACTIVITY ---
        function handleSearch() {
            const query = searchInputEl.value.toLowerCase();
            const filteredStudents = mockStudents.filter(student => {
                return student.id.toLowerCase().includes(query) || 
                       student.name.toLowerCase().includes(query);
            });
            renderStudentTable(filteredStudents);
        }

    </script>
</body>
</html>
