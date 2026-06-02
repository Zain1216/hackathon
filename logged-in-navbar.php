<?php
// Get user profile image for navbar
require_once 'config.php';
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT profile_image FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);
$profile_image = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8Y2lyY2xlIGN4PSIyMCIgY3k9IjIwIiByPSIyMCIgZmlsbD0iI2U1ZTdlYiIvPgogIDxjaXJjbGUgY3g9IjIwIiBjeT0iMTUiIHI9IjEwIiBmaWxsPSIjOWNhM2FmIi8+CiAgPHBhdGggZD0iTTIwIDI1IEMxNCAyNSAxMCAzNSAxMCA0NSBMMzAgNDUgQzMwIDM1IDI2IDI1IDIwIDI1IiBmaWxsPSIjOWNhM2FmIi8+Cjwvc3ZnPg==';
if (!empty($user_data['profile_image'])) {
    $image_path = 'uploads/profiles/' . $user_data['profile_image'];
    if (file_exists($image_path)) {
        $profile_image = $image_path;
    }
}
?>
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-green-700">
            <i class="fas fa-solar-panel text-yellow-400"></i> Campus Charge
        </h1>
        <nav class="flex items-center space-x-4">
            <a href="student-portal.php" class="text-gray-700 hover:text-green-700 font-medium transition">
                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
            </a>
            <a href="user-profile.php" class="text-gray-700 hover:text-green-700 font-medium transition">
                <i class="fas fa-user mr-1"></i> Profile
            </a>
            <div class="flex items-center space-x-3">
                <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile" class="w-8 h-8 rounded-full border-2 border-gray-300">
                <span class="text-gray-700 font-medium"><?php echo htmlspecialchars($_SESSION['user_name']); ?> </span>
            </div>
            <a href="logout.php" class="bg-red-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </nav>
    </div>
</header>
