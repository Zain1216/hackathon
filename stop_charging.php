<?php
session_start();
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$bay_id = $_POST['bay_id'] ?? '';

if (empty($bay_id)) {
    echo json_encode(['success' => false, 'message' => 'Bay ID is required.']);
    exit;
}

// Find active session for this user and bay
$stmt = $pdo->prepare("SELECT id, start_time, energy, cost FROM charging_sessions WHERE user_id = ? AND bay_id = ? AND status = 'active'");
$stmt->execute([$user_id, $bay_id]);
$session = $stmt->fetch();

if (!$session) {
    echo json_encode(['success' => false, 'message' => 'No active charging session found for this bay.']);
    exit;
}

// Calculate final energy and cost (simulate based on time)
$start_time = strtotime($session['start_time']);
$current_time = time();
$duration_seconds = $current_time - $start_time;
$duration_hours = $duration_seconds / 3600; // in hours
$energy_consumed = $session['energy'] + ($duration_hours * 20); // Assume 20 kWh per hour
$cost = $session['cost'] + ($energy_consumed * 20); // Assume 20 PKR per kWh

// Check user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || $user['balance'] < $cost) {
    echo json_encode(['success' => false, 'message' => 'Insufficient balance to complete the session.']);
    exit;
}

// Start transaction
$pdo->beginTransaction();

try {
    // Deduct balance
    $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$cost, $user_id]);

    // Update session
    $stmt = $pdo->prepare("UPDATE charging_sessions SET end_time = NOW(), energy = ?, cost = ?, status = 'completed' WHERE id = ?");
    $stmt->execute([$energy_consumed, $cost, $session['id']]);

    // Update bay status to available and clear user_id
    $stmt = $pdo->prepare("UPDATE parking_bays SET status = 'available', user_id = NULL WHERE id = ?");
    $stmt->execute([$bay_id]);

    // Insert transaction record
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
    $stmt->execute([$user_id, $cost, "Charging at bay $bay_id"]);

    $pdo->commit();

    // Format duration for display
    $hours = floor($duration_seconds / 3600);
    $minutes = floor(($duration_seconds % 3600) / 60);
    $seconds = $duration_seconds % 60;
    $duration_formatted = sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);

    echo json_encode([
        'success' => true,
        'message' => 'Charging session completed successfully.',
        'energy' => $energy_consumed,
        'cost' => $cost,
        'duration' => $duration_formatted,
        'bay_id' => $bay_id
    ]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Failed to complete charging session.']);
}
?>
