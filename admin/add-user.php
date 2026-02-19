<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';

// Check if user is admin
requireAdmin();

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $firstName = sanitize($_POST['first_name']);
    $lastName = sanitize($_POST['last_name']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $userType = sanitize($_POST['user_type']);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    // Validate inputs
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($firstName)) {
        $errors[] = "First name is required.";
    }
    if (empty($lastName)) {
        $errors[] = "Last name is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }
    if (!in_array($userType, ['admin', 'charity_admin', 'donor'])) {
        $errors[] = "Invalid user type.";
    }

    // Check if username or email already exists
    $conn = getDBConnection();
    $checkSql = "SELECT user_id FROM users WHERE username = ? OR email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $errors[] = "Username or email already exists.";
    }

    if (empty($errors)) {
        // Hash password
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $insertSql = "INSERT INTO users (username, email, first_name, last_name, password, user_type, is_active, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("ssssssi", $username, $email, $firstName, $lastName, $passwordHash, $userType, $isActive);

        if ($insertStmt->execute()) {
            header("Location: users.php?message=User added successfully&type=success");
            exit;
        } else {
            $errors[] = "Error adding user: " . $conn->error;
        }
    }
}

include 'includes/admin-header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Add New User</h1>

    <?php if (!empty($errors)): ?>
        <div class="mb-6 p-4 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300">
            <ul class="list-disc list-inside">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="add-user.php" method="POST" class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <div class="mb-4">
            <label for="username" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Username</label>
            <input type="text" id="username" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Email</label>
            <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="first_name" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo isset($firstName) ? htmlspecialchars($firstName) : ''; ?>" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="last_name" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo isset($lastName) ? htmlspecialchars($lastName) : ''; ?>" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="password" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Password</label>
            <input type="password" id="password" name="password" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="confirm_password" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="mb-4">
            <label for="user_type" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">User Type</label>
            <select id="user_type" name="user_type" required class="w-full px-3 py-2 border rounded-lg text-gray-700 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 focus:outline-none focus:border-indigo-500">
                <option value="">Select user type</option>
                <option value="admin" <?php echo (isset($userType) && $userType === 'admin') ? 'selected' : ''; ?>>Admin</option>
                <option value="charity_admin" <?php echo (isset($userType) && $userType === 'charity_admin') ? 'selected' : ''; ?>>Charity Admin</option>
                <option value="donor" <?php echo (isset($userType) && $userType === 'donor') ? 'selected' : ''; ?>>Donor</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center text-gray-700 dark:text-gray-300 font-bold">
                <input type="checkbox" name="is_active" <?php echo isset($isActive) && $isActive ? 'checked' : ''; ?> class="form-checkbox">
                <span class="ml-2">Active</span>
            </label>
        </div>

        <div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">
                Add User
            </button>
            <a href="users.php" class="ml-4 text-indigo-600 hover:text-indigo-800 font-semibold">Cancel</a>
        </div>
    </form>
</div>

<?php
include 'includes/admin-footer.php';
?>
