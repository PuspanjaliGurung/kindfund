<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Charity</title>
    <!-- Tailwind CSS CDN for styling -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex items-center justify-center py-8">
<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

$registerError = '';
$registerSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $charityName = trim($_POST['charity_name']);
    $description = trim($_POST['description']);
    $website = trim($_POST['website']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $registrationNumber = trim($_POST['registration_number']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate inputs
    if (empty($charityName) || empty($description) || empty($email) || empty($password) || empty($confirmPassword)) {
        $registerError = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerError = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
        $registerError = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $registerError = 'Password must be at least 8 characters long.';
    } else {
        $conn = getDBConnection();

        // Check if email already exists in users or charities
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $registerError = 'Email is already registered as a user.';
        } else {
            $stmt = $conn->prepare("SELECT charity_id FROM charities WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $registerError = 'Email is already registered as a charity.';
            }
        }

        if (!$registerError) {
            // Insert charity with is_verified = 0
            $stmt = $conn->prepare("INSERT INTO charities (charity_name, description, website, email, phone, address, registration_number, is_verified) VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
            $stmt->bind_param("sssssss", $charityName, $description, $website, $email, $phone, $address, $registrationNumber);
            if ($stmt->execute()) {
                $charityId = $stmt->insert_id;

                // Create user for charity admin
                $baseUsername = strtolower(preg_replace('/\s+/', '', $charityName));
                $username = $baseUsername;
                $suffix = 1;

                // Check for unique username
                $stmtCheck = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
                $stmtCheck->bind_param("s", $username);
                $stmtCheck->execute();
                $stmtCheck->store_result();

                while ($stmtCheck->num_rows > 0) {
                    $username = $baseUsername . $suffix;
                    $suffix++;
                    $stmtCheck->bind_param("s", $username);
                    $stmtCheck->execute();
                    $stmtCheck->store_result();
                }
                $stmtCheck->close();

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $userType = 'charity_admin';

                $stmtUser = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, user_type) VALUES (?, ?, ?, ?, ?, ?)");
                $firstName = $charityName;
                $lastName = '';
                $stmtUser->bind_param("ssssss", $username, $email, $hashedPassword, $firstName, $lastName, $userType);
                if ($stmtUser->execute()) {
                    $userId = $stmtUser->insert_id;

                    // Update charity admin_id
                    $stmtUpdate = $conn->prepare("UPDATE charities SET admin_id = ? WHERE charity_id = ?");
                    $stmtUpdate->bind_param("ii", $userId, $charityId);
                    $stmtUpdate->execute();

                    // Auto-login charity admin
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_type'] = $userType;
                    $_SESSION['username'] = $username;

                    header("Location: charity-dashboard.php");
                    exit;
                } else {
                    $registerError = 'Failed to create charity admin user.';
                }
            } else {
                $registerError = 'Failed to register charity.';
            }
        }
    }
}
?>

<div class="w-full max-w-3xl bg-white dark:bg-gray-800 rounded-2xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
    <div class="flex flex-col items-center justify-center pt-8 pb-2 px-12">
        <div class="mb-4 flex flex-col items-center">
            <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mb-2">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3 0 1.657 1.343 3 3 3s3-1.343 3-3c0-1.657-1.343-3-3-3zm0 0V4m0 7v9m-7-7h14"/></svg>
            </div>
            <h1 class="text-3xl font-extrabold text-center text-gray-800 dark:text-gray-100 mb-1">Register Your Charity</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm text-center">Create your charity account to get started</p>
        </div>
        <?php if ($registerError): ?>
            <div class="w-full bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded mb-4">
                <p><?php echo $registerError; ?></p>
            </div>
        <?php endif; ?>
        <form method="POST" action="" enctype="multipart/form-data" data-validate="true" class="w-full grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5 mt-2">
            <div>
                <label for="charity_name" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Charity Name *</label>
                <input type="text" id="charity_name" name="charity_name" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
            </div>
            <div>
                <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Description *</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400" required></textarea>
            </div>
            <div>
                <label for="logo" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Logo</label>
                <input type="file" id="logo" name="logo" accept="image/*" class="w-full text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="website" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Website</label>
                <input type="url" id="website" name="website" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="email" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Email *</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
            </div>
            <div>
                <label for="phone" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Phone</label>
                <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="address" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Address</label>
                <textarea id="address" name="address" rows="2" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
            </div>
            <div>
                <label for="registration_number" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Registration Number</label>
                <input type="text" id="registration_number" name="registration_number" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="password" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Password *</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
                <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">Must be at least 8 characters long</p>
            </div>
            <div>
                <label for="confirm_password" class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-1">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" class="w-full px-4 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-400" required>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 hover:from-indigo-600 hover:via-purple-600 hover:to-pink-600 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition duration-300 text-lg tracking-wide">
                    Register Charity
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
