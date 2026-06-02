 <?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$response = ['success' => false, 'message' => ''];

// Validate and sanitize input
$current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
$new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';

// Validation
$errors = [];

if (empty($current_password)) {
    $errors[] = 'Current password is required.';
}

if (empty($new_password)) {
    $errors[] = 'New password is required.';
} elseif (strlen($new_password) < 8) {
    $errors[] = 'New password must be at least 8 characters long.';
}

// If validation errors, return them
if (!empty($errors)) {
    $response['message'] = implode(' ', $errors);
    echo json_encode($response);
    exit();
}

// Fetch current user data
$get_user_query = "SELECT password FROM users WHERE id = ?";
$stmt = mysqli_prepare($connect, $get_user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    $response['message'] = 'User not found.';
    echo json_encode($response);
    exit();
}

// Verify current password - handle both MD5 and bcrypt
$is_valid = false;
$needs_migration = false;

// Check if it's a bcrypt hash (starts with $2y$ or $2a$)
if (password_verify($current_password, $user['password'])) {
    $is_valid = true;
} 
// Check if it's an MD5 hash (32 hex characters)
elseif (strlen($user['password']) === 32 && ctype_xdigit($user['password'])) {
    // Verify against MD5
    if (md5($current_password) === $user['password']) {
        $is_valid = true;
        $needs_migration = true;
    }
}

if (!$is_valid) {
    $response['message'] = 'Current password is incorrect.';
    echo json_encode($response);
    exit();
}

// Hash new password with bcrypt
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password
$update_query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
$stmt = mysqli_prepare($connect, $update_query);
mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);

if (mysqli_stmt_execute($stmt)) {
    $response['success'] = true;
    $response['message'] = 'Password changed successfully!';
} else {
    $response['message'] = 'Error changing password. Please try again.';
}

mysqli_stmt_close($stmt);
echo json_encode($response);
?>