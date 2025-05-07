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

<div class="max-w-md mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
    <div class="p-6">
        <h1 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-200 mb-6">Register Your Charity</h1>

        <?php if ($registerError): ?>
            <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded mb-4">
                <p><?php echo $registerError; ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" data-validate="true">
            <div class="mb-4">
                <label for="charity_name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Charity Name *</label>
                <input type="text" id="charity_name" name="charity_name" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Description *</label>
                <textarea id="description" name="description" rows="4" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500" required></textarea>
            </div>

            <div class="mb-4">
                <label for="logo" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Logo</label>
                <input type="file" id="logo" name="logo" accept="image/*" class="w-full text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>

            <div class="mb-4">
                <label for="website" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Website</label>
                <input type="url" id="website" name="website" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Email *</label>
                <input type="email" id="email" name="email" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Phone</label>
                <input type="tel" id="phone" name="phone" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>

            <div class="mb-4">
                <label for="address" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Address</label>
                <textarea id="address" name="address" rows="3" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500"></textarea>
            </div>

            <div class="mb-4">
                <label for="registration_number" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Registration Number</label>
                <input type="text" id="registration_number" name="registration_number" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Password *</label>
                <input type="password" id="password" name="password" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500" required>
                <p class="text-gray-600 dark:text-gray-400 text-xs mt-1">Must be at least 8 characters long</p>
            </div>

            <div class="mb-6">
                <label for="confirm_password" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" class="w-full px-3 py-2 text-base border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500" required>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                Register Charity
            </button>
        </form>
    </div>
</div>
