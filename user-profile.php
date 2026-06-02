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
$query = "SELECT id, name, display_name, email, profile_image FROM users WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: login.php");
    exit();
}

// Set profile image path
$profile_image = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDIwMCAyMDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiAgPGNpcmNsZSBjeD0iMTAwIiBjeT0iMTAwIiByPSIxMDAiIGZpbGw9IiNlNWU3ZWIiLz4KICA8Y2lyY2xlIGN4PSIxMDAiIGN5PSI4MCIgcj0iNDAiIGZpbGw9IiM5Y2EzYWYiLz4KICA8cGF0aCBkPSJNMTAwIDEzMCBDNzAgMTMwIDUwIDE1MCA1MCAxNzAgTDE1MCAxNzAgQzE1MCAxNTAgMTMwIDEzMCAxMDAgMTMwIiBmaWxsPSIjOWNhM2FmIi8+Cjwvc3ZnPg==';

if (!empty($user['profile_image'])) {
    $image_path = 'uploads/profiles/' . $user['profile_image'];
    if (file_exists($image_path)) {
        $profile_image = $image_path;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $response = ['success' => false, 'message' => ''];

    // Validate and sanitize input
    $name = trim($_POST['name'] ?? '');
    $display_name = trim($_POST['display_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required.';
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    // Handle profile image upload
    $profile_image_filename = $user['profile_image']; // Keep existing if no new upload

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB

        $file_type = $_FILES['profile_image']['type'];
        $file_size = $_FILES['profile_image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $errors[] = 'Only JPEG, PNG, and GIF images are allowed.';
        } elseif ($file_size > $max_size) {
            $errors[] = 'Image size must be less than 5MB.';
        } else {
            // Generate unique filename
            $extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
            $profile_image_filename = uniqid('profile_', true) . '.' . $extension;

            // Move uploaded file
            $upload_path = 'uploads/profiles/' . $profile_image_filename;
            if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                $errors[] = 'Failed to upload image.';
            } else {
                // Delete old profile image if exists
                if (!empty($user['profile_image'])) {
                    $old_image_path = 'uploads/profiles/' . $user['profile_image'];
                    if (file_exists($old_image_path)) {
                        unlink($old_image_path);
                    }
                }
            }
        }
    }

    // If validation errors, return them
    if (!empty($errors)) {
        $response['message'] = implode(' ', $errors);
        echo json_encode($response);
        exit();
    }

    // Update user data
    $update_query = "UPDATE users SET name = ?, display_name = ?, email = ?, profile_image = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $pdo->prepare($update_query);

    if ($stmt->execute([$name, $display_name, $email, $profile_image_filename, $user_id])) {
        $response['success'] = true;
        $response['message'] = 'Profile updated successfully!';
        // Update session name if changed
        $_SESSION['user_name'] = $name;
    } else {
        $response['message'] = 'Error updating profile. Please try again.';
    }

    echo json_encode($response);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Charge - Student Profile</title>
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
            background-color: #f1f5f9;
        }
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

<body class="font-sans bg-gray-50">
    <!-- Include the logged-in navbar -->
    <?php include 'logged-in-navbar.php'; ?>

    <div class="container mx-auto px-6 py-8">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
            <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Student Profile</h1>

            <!-- Success/Error Messages -->
            <div id="message-container"></div>

            <form id="profile-form" enctype="multipart/form-data" class="space-y-6">
                <!-- Profile Image Section -->
                <div class="flex flex-col items-center">
                    <div class="relative">
                        <div id="profile-image-preview" class="bg-center bg-no-repeat aspect-square bg-cover rounded-full min-h-32 w-32 cursor-pointer hover:opacity-80 transition-opacity"
                             style='background-image: url("<?php echo htmlspecialchars($profile_image); ?>");'
                             onclick="document.getElementById('profile-image-input').click()">
                        </div>
                        <input type="file" id="profile-image-input" name="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <div class="absolute bottom-0 right-0 bg-blue-500 rounded-full p-2 cursor-pointer hover:bg-blue-600 transition" onclick="document.getElementById('profile-image-input').click()">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">Click to change profile picture</p>
                </div>

                <!-- Form Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Student ID (Read-only) -->
                    <div>
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                        <input type="text" id="student_id" name="student_id"
                               class="w-full p-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed"
                               value="<?php echo htmlspecialchars($user['id']); ?>" readonly>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition"
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <!-- Display Name -->
                    <div>
                        <label for="display_name" class="block text-sm font-medium text-gray-700 mb-2">Display Name</label>
                        <input type="text" id="display_name" name="display_name"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition"
                               value="<?php echo htmlspecialchars($user['display_name'] ?? ''); ?>"
                               placeholder="Optional display name">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:border-green-600 focus:ring-2 focus:ring-green-200 transition"
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    <button type="submit" id="profile-save-button"
                            class="flex-1 bg-green-600 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:bg-green-700 transition duration-300 flex items-center justify-center">
                        <span id="profile-save-text">Save Changes</span>
                        <div id="profile-save-spinner" class="loading-spinner hidden ml-2"></div>
                    </button>

                    <a href="change_password.php"
                       class="flex-1 bg-blue-600 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:bg-blue-700 transition duration-300 text-center">
                        Change Password
                    </a>

                    <a href="student-portal.php"
                       class="flex-1 bg-gray-600 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:bg-gray-700 transition duration-300 text-center">
                        Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Display messages
        <?php if (isset($_SESSION['profile_message'])): ?>
            showMessage('<?php echo addslashes($_SESSION['profile_message']); ?>', 'success');
            <?php unset($_SESSION['profile_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['profile_error'])): ?>
            showMessage('<?php echo addslashes($_SESSION['profile_error']); ?>', 'error');
            <?php unset($_SESSION['profile_error']); ?>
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

        // Profile image preview
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-image-preview').style.backgroundImage = `url(${e.target.result})`;
                };
                reader.readAsDataURL(file);
            }
        }

        // Profile form submission
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const profileSaveButton = document.getElementById('profile-save-button');
            const profileSaveText = document.getElementById('profile-save-text');
            const profileSaveSpinner = document.getElementById('profile-save-spinner');

            // Disable button and show spinner
            profileSaveButton.disabled = true;
            profileSaveText.textContent = 'Saving...';
            profileSaveSpinner.classList.remove('hidden');

            // Get form data
            const formData = new FormData(this);

            // Submit profile update
            fetch('user-profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('Profile updated successfully!', 'success');
                    // Reload page after short delay to show updated data
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('Error updating profile. Please try again.', 'error');
            })
            .finally(() => {
                // Re-enable button and hide spinner
                profileSaveButton.disabled = false;
                profileSaveText.textContent = 'Save Changes';
                profileSaveSpinner.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
