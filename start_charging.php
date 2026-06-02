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

// Check if bay is reserved by the user
$stmt = $pdo->prepare("SELECT status, user_id FROM parking_bays WHERE id = ?");
$stmt->execute([$bay_id]);
$bay = $stmt->fetch();

if (!$bay || $bay['status'] !== 'reserved' || $bay['user_id'] !== $user_id) {
    echo json_encode(['success' => false, 'message' => 'Parking bay is not reserved by you.']);
    exit;
}

// Check if user already has an active session
$stmt = $pdo->prepare("SELECT id FROM charging_sessions WHERE user_id = ? AND status = 'active'");
$stmt->execute([$user_id]);
$active_session = $stmt->fetch();

if ($active_session) {
    echo json_encode(['success' => false, 'message' => 'You already have an active charging session.']);
    exit;
}

// Start transaction
$pdo->beginTransaction();

try {
    // Update bay status to charging
    $stmt = $pdo->prepare("UPDATE parking_bays SET status = 'charging' WHERE id = ?");
    $stmt->execute([$bay_id]);

    // Insert new charging session
    $stmt = $pdo->prepare("INSERT INTO charging_sessions (user_id, bay_id, status) VALUES (?, ?, 'active')");
    $stmt->execute([$user_id, $bay_id]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Charging session started successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Failed to start charging session.']);
}
?>
