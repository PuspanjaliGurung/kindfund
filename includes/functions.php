<?php
require_once(__DIR__ . '/../config/db.php');


/**
 * Write message to log file
 * 
 * @param string $message The message to log
 * @param string $file The log file name
 * @return bool Success or failure
 */
function writeToLog($message, $file = 'general.log') {
    $logDir = ROOT_PATH . 'logs/';
    $logPath = $logDir . $file;
    
    // Create timestamp
    $timestamp = date('Y-m-d H:i:s');
    $formattedMessage = "[$timestamp] $message" . PHP_EOL;
    
    // Try to write to file
    $result = file_put_contents($logPath, $formattedMessage, FILE_APPEND);
    
    return $result !== false;
}






// Clean and sanitize input data
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Redirect to a specific page
function redirect($page) {
    header("Location: " . SITE_URL . "/" . $page);
    exit;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user info
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $userId = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Format currency
function formatCurrency($amount) {
    if (defined('CURRENCY_SYMBOL')) {
        return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
    } else {
        return 'Rs. ' . number_format($amount, 2);
    }
}

// Format currency specifically in Nepali format
function formatNepaliCurrency($amount) {
    return 'Rs. ' . number_format($amount, 2);
}
// Get active campaigns
function getActiveCampaigns($limit = 6) {
    $conn = getDBConnection();
    $sql = "SELECT c.*, ch.charity_name 
            FROM campaigns c 
            JOIN charities ch ON c.charity_id = ch.charity_id 
            WHERE c.is_active = 1 AND c.end_date >= NOW() 
            ORDER BY c.creation_date DESC 
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $campaigns = [];
    while ($row = $result->fetch_assoc()) {
        $campaigns[] = $row;
    }
    
    return $campaigns;
}

// Calculate campaign progress percentage
function calculateProgress($current, $goal) {
    if ($goal <= 0) return 0;
    $progress = ($current / $goal) * 100;
    return min(100, $progress); // Cap at 100%
}

// Get upcoming events
function getUpcomingEvents($limit = 4) {
    $conn = getDBConnection();
    $sql = "SELECT e.*, ch.charity_name 
            FROM events e 
            JOIN charities ch ON e.charity_id = ch.charity_id 
            WHERE e.is_active = 1 AND e.event_date >= NOW() 
            ORDER BY e.event_date ASC 
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    
    return $events;
}

// Recommendation algorithm function
/**
 * Update user profile information
 * 
 * @param int $userId The user ID to update
 * @param array $data Associative array of fields to update
 * @return bool True on success, false on failure
 */
function updateUserProfile($userId, $data) {
    $conn = getDBConnection();
    
    // Prepare SET clause
    $setParts = [];
    $params = [];
    $types = '';
    
    foreach ($data as $field => $value) {
        $setParts[] = "$field = ?";
        $params[] = $value;
        $types .= 's'; // All fields are strings
    }
    
    if (empty($setParts)) {
        return false;
    }
    
    $sql = "UPDATE users SET " . implode(', ', $setParts) . " WHERE user_id = ?";
    $params[] = $userId;
    $types .= 'i'; // user_id is integer
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    $result = $stmt->execute();
    
    // Update session if email was changed
    if ($result && isset($data['email'])) {
        $_SESSION['email'] = $data['email'];
    }
    
    return $result;
}

function hasUserDonated($userId) {
    $conn = getDBConnection();
    $sql = "SELECT COUNT(*) as donation_count FROM donations WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['donation_count'] > 0;
}

function getRecommendedCampaignsMathematical($userId, $limit = 3) {
    $conn = getDBConnection();

    // Fetch all campaigns with their categories
    $sql = "SELECT c.campaign_id, c.title, c.goal_amount, c.current_amount, c.end_date, c.description, c.campaign_image, ch.charity_name, cc.category_id
            FROM campaigns c
            JOIN charities ch ON c.charity_id = ch.charity_id
            JOIN campaign_categories cc ON c.campaign_id = cc.campaign_id
            WHERE c.is_active = 1 AND c.end_date >= NOW()";
    $result = $conn->query($sql);

    $campaigns = [];
    $campaignCategories = [];

    while ($row = $result->fetch_assoc()) {
        $campaigns[$row['campaign_id']] = [
            'campaign_id' => $row['campaign_id'],
            'campaign_name' => $row['title'],
            'goal_amount' => $row['goal_amount'],
            'current_amount' => $row['current_amount'],
            'end_date' => $row['end_date'],
            'description' => $row['description'],
            'campaign_image' => $row['campaign_image'],
            'charity_name' => $row['charity_name'],
        ];
        if (!isset($campaignCategories[$row['campaign_id']])) {
            $campaignCategories[$row['campaign_id']] = [];
        }
        $campaignCategories[$row['campaign_id']][] = $row['category_id'];
    }

    // Fetch user donation categories
    $sql = "SELECT DISTINCT cc.category_id
            FROM donations d
            JOIN campaigns c ON d.campaign_id = c.campaign_id
            JOIN campaign_categories cc ON c.campaign_id = cc.campaign_id
            WHERE d.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $userCategories = [];
    while ($row = $result->fetch_assoc()) {
        $userCategories[] = $row['category_id'];
    }

    if (empty($userCategories)) {
        // If no user categories, return random campaigns
        $sql = "SELECT c.campaign_id, c.title, c.goal_amount, c.current_amount, c.end_date, c.description, c.campaign_image, ch.charity_name 
                FROM campaigns c 
                JOIN charities ch ON c.charity_id = ch.charity_id 
                WHERE c.is_active = 1 AND c.end_date >= NOW() 
                ORDER BY RAND() 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $randomCampaigns = [];
        while ($row = $result->fetch_assoc()) {
            $randomCampaigns[] = $row;
        }
        return $randomCampaigns;
    }

    // Calculate similarity scores using Jaccard index
    $scores = [];
    foreach ($campaignCategories as $campaignId => $categories) {
        $intersection = count(array_intersect($userCategories, $categories));
        $union = count(array_unique(array_merge($userCategories, $categories)));
        $scores[$campaignId] = $union > 0 ? $intersection / $union : 0;
    }

    // Sort campaigns by similarity score descending
    arsort($scores);

    // Get campaigns user already donated to
    $sql = "SELECT campaign_id FROM donations WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $donatedCampaigns = [];
    while ($row = $result->fetch_assoc()) {
        $donatedCampaigns[] = $row['campaign_id'];
    }

    // Filter out campaigns user already donated to and get top recommendations
    $recommendedCampaigns = [];
    foreach ($scores as $campaignId => $score) {
        if (!in_array($campaignId, $donatedCampaigns)) {
            $recommendedCampaigns[] = $campaigns[$campaignId];
            if (count($recommendedCampaigns) >= $limit) {
                break;
            }
        }
    }

    // If not enough recommendations, fill with random campaigns
    if (count($recommendedCampaigns) < $limit) {
        $remaining = $limit - count($recommendedCampaigns);
        $existingIds = array_column($recommendedCampaigns, 'campaign_id');
        $excludeIds = empty($existingIds) ? "" : "AND c.campaign_id NOT IN (" . implode(',', $existingIds) . ")";
        $sql = "SELECT c.campaign_id, c.title, c.goal_amount, c.current_amount, c.end_date, c.description, c.campaign_image, ch.charity_name 
                FROM campaigns c 
                JOIN charities ch ON c.charity_id = ch.charity_id 
                WHERE c.is_active = 1 AND c.end_date >= NOW() 
                $excludeIds
                ORDER BY RAND() 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $remaining);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $recommendedCampaigns[] = $row;
        }
    }

    return $recommendedCampaigns;
}
