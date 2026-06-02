<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch current charging session if any
$stmt = $pdo->prepare("SELECT cs.*, pb.id as bay_id FROM charging_sessions cs JOIN parking_bays pb ON cs.bay_id = pb.id WHERE cs.user_id = ? AND cs.status = 'active'");
$stmt->execute([$user_id]);
$current_session = $stmt->fetch();

if ($current_session) {
    // Calculate real-time energy and cost based on elapsed time
    $start_time = strtotime($current_session['start_time']);
    $current_time = time();
    $elapsed_seconds = $current_time - $start_time;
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

    echo json_encode([
        'success' => true,
        'session' => [
            'hub' => substr($current_session['bay_id'], 0, strpos($current_session['bay_id'], '-')),
            'timer' => $timer,
            'energy' => round($energy, 2),
            'cost' => round($cost, 2),
            'start_time' => $current_session['start_time'],
            'elapsed_seconds' => $elapsed_seconds
        ]
    ]);
} else {
    echo json_encode(['success' => true, 'session' => null]);
}
?>
