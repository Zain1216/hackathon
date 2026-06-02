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
$reservation_fee = 10.00; // Fixed reservation fee in PKR

if (empty($bay_id)) {
    echo json_encode(['success' => false, 'message' => 'Bay ID is required.']);
    exit;
}

// Check if bay is available
$stmt = $pdo->prepare("SELECT status FROM parking_bays WHERE id = ?");
$stmt->execute([$bay_id]);
$bay = $stmt->fetch();

if (!$bay || $bay['status'] !== 'available') {
    echo json_encode(['success' => false, 'message' => 'Parking bay is not available for reservation.']);
    exit;
}

// Check user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || $user['balance'] < $reservation_fee) {
    echo json_encode(['success' => false, 'message' => 'Insufficient balance for reservation.']);
    exit;
}

// Start transaction
$pdo->beginTransaction();

try {
    // Deduct balance
    $stmt = $pdo->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$reservation_fee, $user_id]);

    // Update bay status to reserved and set user_id
    $stmt = $pdo->prepare("UPDATE parking_bays SET status = 'reserved', user_id = ? WHERE id = ?");
    $stmt->execute([$user_id, $bay_id]);

    // Insert transaction record
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'debit', ?, ?)");
    $stmt->execute([$user_id, $reservation_fee, "Reservation fee for bay $bay_id"]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Parking bay reserved successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Failed to reserve parking bay.']);
}
?>
