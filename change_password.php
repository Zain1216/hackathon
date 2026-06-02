 <?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Fetch user data
$query = "SELECT user_name, display_name, email, profile_image FROM users WHERE id = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Set profile image path
$profile_image = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiAgPGNpcmNsZSBjeD0iMTAwIiBjeT0iMTAwIiByPSIxMDAiIGZpbGw9IiNlNWU3ZWIiLz4KICA8Y2lyY2xlIGN4PSIxMDAiIGN5PSI4MCIgcj0iNDAiIGZpbGw9IiM5Y2EzYWYiLz4KICA8cGF0aCBkPSJNMTAwIDEzMCBDNzAgMTMwIDUwIDE1MCA1MCAxNzAgTDE1MCAxNzAgQzE1MCAxNTAgMTMwIDEzMCAxMDAgMTMwIiBmaWxsPSIjOWNhM2FmIi8+Cjwvc3ZnPg==';

if (!empty($user['profile_image'])) {
    $image_path = 'uploads/profiles/' . $user['profile_image'];
    if (file_exists($image_path)) {
        $profile_image = $image_path;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link rel="stylesheet" as="style" onload="this.rel='stylesheet'" href="https://fonts.googleapis.com/css2?display=swap&family=Manrope:wght@400;500;700;800&family=Noto+Sans:wght@400;500;700;900" />
    <title>Stitch Design - Change Password</title>
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style>
        .loading-spinner {
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div id="navbar-container"></div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function () {
            $("#navbar-container").load("navbar-login.php");
        });
    </script>

    <div class="px-4 md:px-8 lg:px-40 flex flex-1 justify-center py-5">
        <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap justify-between gap-3 p-4">
                <p class="text-[#121517] tracking-light text-[32px] font-bold leading-tight min-w-72">Change Password</p>
            </div>
            
            <!-- Success/Error Messages -->
            <div id="message-container"></div>
            
            <div class="flex p-4 @container">
                <div class="flex w-full flex-col gap-4 items-center">
                    <div class="flex gap-4 flex-col items-center">
                        <div class="relative">
                            <div id="profile-image-preview" class="bg-center bg-no-repeat aspect-square bg-cover rounded-full min-h-32 w-32 cursor-pointer hover:opacity-80 transition-opacity" 
                                 style='background-image: url("<?php echo htmlspecialchars($profile_image); ?>");'
                                 onclick="document.getElementById('profile-image-input').click()">
                            </div>
                            <input type="file" id="profile-image-input" name="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                            <div class="absolute bottom-0 right-0 bg-blue-500 rounded-full p-2 cursor-pointer" onclick="document.getElementById('profile-image-input').click()">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <p class="text-[#121517] text-[22px] font-bold leading-tight tracking-[-0.015em] text-center"><?php echo htmlspecialchars($user['display_name'] ?? $user['user_name']); ?></p>
                            <p class="text-[#687782] text-base font-normal leading-normal text-center">@<?php echo htmlspecialchars(strtolower(str_replace(' ', '_', $user['user_name']))); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <form id="password-form" class="space-y-6">
                <h2 class="text-[#121517] text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Change Your Password</h2>
                
                <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
                    <label class="flex flex-col min-w-40 flex-1">
                        <p class="text-[#121517] text-base font-medium leading-normal pb-2">Current Password</p>
                        <input type="password" name="current_password" id="current_password"
                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-xl text-[#121517] focus:outline-0 focus:ring-0 border border-[#dde1e4] bg-white focus:border-[#dde1e4] h-14 placeholder:text-[#687782] p-[15px] text-base font-normal leading-normal"
                               placeholder="Enter current password"
                               required />
                    </label>
                </div>
                
                <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
                    <label class="flex flex-col min-w-40 flex-1">
                        <p class="text-[#121517] text-base font-medium leading-normal pb-2">New Password</p>
                        <input type="password" name="new_password" id="new_password"
                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-xl text-[#121517] focus:outline-0 focus:ring-0 border border-[#dde1e4] bg-white focus:border-[#dde1e4] h-14 placeholder:text-[#687782] p-[15px] text-base font-normal leading-normal"
                               placeholder="Enter new password"
                               required />
                    </label>
                </div>
                
                <div class="flex max-w-[480px] flex-wrap items-end gap-4 px-4 py-3">
                    <label class="flex flex-col min-w-40 flex-1">
                        <p class="text-[#121517] text-base font-medium leading-normal pb-2">Confirm New Password</p>
                        <input type="password" name="confirm_password" id="confirm_password"
                               class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-xl text-[#121517] focus:outline-0 focus:ring-0 border border-[#dde1e4] bg-white focus:border-[#dde1e4] h-14 placeholder:text-[#687782] p-[15px] text-base font-normal leading-normal"
                               placeholder="Confirm new password"
                               required />
                    </label>
                </div>
                
                <div class="flex px-4 py-3">
                    <button type="submit" id="password-save-button" 
                            class="flex h-10 flex-1 justify-center items-center rounded-xl bg-[#121517] text-white text-sm font-medium leading-normal hover:bg-gray-800 transition-colors">
                        <span id="password-save-text">Change Password</span>
                        <div id="password-save-spinner" class="loading-spinner hidden ml-2"></div>
                    </button>
                </div>
                
                <div class="flex px-4 py-3">
                    <a href="user-profile.php" 
                            class="flex h-10 flex-1 justify-center items-center rounded-xl bg-[#121517] text-white text-sm font-medium leading-normal hover:bg-gray-800 transition-colors">
                        Back to Profile
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Display messages
        <?php if (isset($_SESSION['password_message'])): ?>
            showMessage('<?php echo addslashes($_SESSION['password_message']); ?>', 'success');
            <?php unset($_SESSION['password_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['password_error'])): ?>
            showMessage('<?php echo addslashes($_SESSION['password_error']); ?>', 'error');
            <?php unset($_SESSION['password_error']); ?>
        <?php endif; ?>

        function showMessage(message, type) {
            const container = document.getElementById('message-container');
            const alertClass = type === 'success' 
                ? 'bg-green-100 border-green-400 text-green-700' 
                : 'bg-red-100 border-red-400 text-red-700';
            
            container.innerHTML = `
                <div class="border px-4 py-3 rounded relative mb-4 ${alertClass}" role="alert">
                    <span class="block sm:inline">${message}</span>
                </div>
            `;
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                container.innerHTML = '';
            }, 5000);
        }

        // Password change form submission
        document.getElementById('password-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const passwordSaveButton = document.getElementById('password-save-button');
            const passwordSaveText = document.getElementById('password-save-text');
            const passwordSaveSpinner = document.getElementById('password-save-spinner');
            
            // Disable button and show spinner
            passwordSaveButton.disabled = true;
            passwordSaveText.textContent = 'Changing...';
            passwordSaveSpinner.classList.remove('hidden');
            
            // Get form values
            const currentPassword = document.getElementById('current_password').value;
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // Validate passwords
            if (!currentPassword) {
                showMessage('Current password is required.', 'error');
                resetPasswordButton();
                return;
            }
            
            if (!newPassword) {
                showMessage('New password is required.', 'error');
                resetPasswordButton();
                return;
            }
            
            if (newPassword.length < 8) {
                showMessage('New password must be at least 8 characters long.', 'error');
                resetPasswordButton();
                return;
            }
            
            if (newPassword !== confirmPassword) {
                showMessage('New passwords do not match.', 'error');
                resetPasswordButton();
                return;
            }
            
            if (newPassword === currentPassword) {
                showMessage('New password must be different from current password.', 'error');
                resetPasswordButton();
                return;
            }
            
            // Prepare form data
            const formData = new FormData();
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);
            
            // Submit password change
            fetch('change_password_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Password changed successfully!', 'success');
                    // Clear form fields
                    document.getElementById('current_password').value = '';
                    document.getElementById('new_password').value = '';
                    document.getElementById('confirm_password').value = '';
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error changing password. Please try again.', 'error');
            })
            .finally(() => {
                resetPasswordButton();
            });
            
            function resetPasswordButton() {
                passwordSaveButton.disabled = false;
                passwordSaveText.textContent = 'Change Password';
                passwordSaveSpinner.classList.add('hidden');
            }
        });

        // Real-time password validation
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            if (password && password.length < 8) {
                this.setCustomValidity('Password must be at least 8 characters');
            } else {
                this.setCustomValidity('');
            }
        });

        document.getElementById('confirm_password').addEventListener('input', function() {
            const confirmPassword = this.value;
            const newPassword = document.getElementById('new_password').value;
            if (confirmPassword && confirmPassword !== newPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
<?php
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    // Verify current password
    if (!password_verify($current_password, $user['password'])) {
        $response['message'] = 'Current password is incorrect.';
        echo json_encode($response);
        exit();
    }

    // Hash new password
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
}
?>