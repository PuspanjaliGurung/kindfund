<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/admin-auth.php';
require_once '../includes/auth.php';

// Require charity admin authentication
requireCharityAdmin();

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Get charity info for this charity admin
$charityQuery = "SELECT c.* FROM charities c JOIN users u ON c.admin_id = u.user_id WHERE u.user_id = ?";
$stmt = $conn->prepare($charityQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$charityResult = $stmt->get_result();
$charity = $charityResult->fetch_assoc();

if (!$charity) {
    die("Charity not found.");
}

// Get campaigns for this charity only if verified
$campaigns = [];
if ($charity['is_verified']) {
$campaignsQuery = "SELECT campaign_id, title, goal_amount, current_amount, start_date, end_date, is_active, campaign_image FROM campaigns WHERE charity_id = ? ORDER BY creation_date DESC";
    $campaignsStmt = $conn->prepare($campaignsQuery);
    $campaignsStmt->bind_param("i", $charity['charity_id']);
    $campaignsStmt->execute();
    $campaignsResult = $campaignsStmt->get_result();

    while ($row = $campaignsResult->fetch_assoc()) {
        $campaigns[] = $row;
    }
}

include '../admin/includes/admin-header.php';
?>

<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Charity Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Stats Card: Total Donations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 mr-4">
                    <i class="fas fa-hand-holding-heart text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Donations</p>
                    <p class="text-2xl font-bold text-gray-800">
                        <?php
                        $donationQuery = "SELECT COUNT(*) as total, SUM(amount) as amount FROM donations d JOIN campaigns c ON d.campaign_id = c.campaign_id WHERE c.charity_id = ?";
                        $donationStmt = $conn->prepare($donationQuery);
                        $donationStmt->bind_param("i", $charity['charity_id']);
                        $donationStmt->execute();
                        $donationResult = $donationStmt->get_result()->fetch_assoc();
                        echo $donationResult['total'] ?? 0;
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats Card: Total Amount -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-4">
                    <i class="fas fa-money-bill-wave text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Amount</p>
                    <p class="text-2xl font-bold text-gray-800">
                        <?php
                        echo number_format($donationResult['amount'] ?? 0, 2);
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats Card: Active Campaigns -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-4">
                    <i class="fas fa-bullhorn text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Active Campaigns</p>
                    <p class="text-2xl font-bold text-gray-800">
                        <?php
                        $activeCampaignsQuery = "SELECT COUNT(*) as total FROM campaigns WHERE charity_id = ? AND is_active = 1";
                        $activeCampaignsStmt = $conn->prepare($activeCampaignsQuery);
                        $activeCampaignsStmt->bind_param("i", $charity['charity_id']);
                        $activeCampaignsStmt->execute();
                        $activeCampaignsResult = $activeCampaignsStmt->get_result()->fetch_assoc();
                        echo $activeCampaignsResult['total'] ?? 0;
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php if (!$charity['is_verified']): ?>
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
            Your charity registration is currently under review. You will be able to create campaigns and view donations once your charity is verified by an administrator.
        </div>
    <?php else: ?>
        <div>
            <h2 class="text-xl font-semibold mb-4">Your Campaigns</h2>
<a href="../admin/add-campaign.php" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Create New Campaign</a>

            <?php if (empty($campaigns)): ?>
                <p>No campaigns found. Start by creating a new campaign.</p>
            <?php else: ?>
                <table class="min-w-full bg-white border border-gray-200 rounded">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Image</th>
                            <th class="border px-4 py-2">Goal Amount</th>
                            <th class="border px-4 py-2">Current Amount</th>
                            <th class="border px-4 py-2">Start Date</th>
                            <th class="border px-4 py-2">End Date</th>
                            <th class="border px-4 py-2">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($campaigns as $campaign): ?>
            <tr>
                <td class="border px-4 py-2">
                    <?php if (!empty($campaign['campaign_image']) && file_exists(__DIR__ . '/../uploads/campaigns/' . $campaign['campaign_image'])): ?>
                        <img src="<?php echo SITE_URL . '/uploads/campaigns/' . htmlspecialchars($campaign['campaign_image']); ?>" alt="<?php echo htmlspecialchars($campaign['title']); ?>" class="w-16 h-16 object-cover rounded">
                    <?php else: ?>
                        <span>No Image</span>
                    <?php endif; ?>
                </td>
                <td class="border px-4 py-2"><?php echo number_format($campaign['goal_amount'], 2); ?></td>
                <td class="border px-4 py-2"><?php echo number_format($campaign['current_amount'], 2); ?></td>
                <td class="border px-4 py-2"><?php echo htmlspecialchars($campaign['start_date']); ?></td>
                <td class="border px-4 py-2"><?php echo htmlspecialchars($campaign['end_date']); ?></td>
                <td class="border px-4 py-2"><?php echo $campaign['is_active'] ? 'Active' : 'Inactive'; ?></td>
            </tr>
        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden mt-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-800">Recent Donations</h2>
            </div>
            <div class="p-6">
                <?php
                $recentDonationsQuery = "
                    SELECT d.*, u.username, c.title as campaign_title
                    FROM donations d
                    JOIN users u ON d.user_id = u.user_id
                    JOIN campaigns c ON d.campaign_id = c.campaign_id
                    WHERE c.charity_id = ?
                    ORDER BY d.donation_date DESC
                    LIMIT 5
                ";
                $recentDonationsStmt = $conn->prepare($recentDonationsQuery);
                $recentDonationsStmt->bind_param("i", $charity['charity_id']);
                $recentDonationsStmt->execute();
                $recentDonationsResult = $recentDonationsStmt->get_result();
                $recentDonations = [];
                while ($row = $recentDonationsResult->fetch_assoc()) {
                    $recentDonations[] = $row;
                }
                ?>

                <?php if (empty($recentDonations)): ?>
                    <p class="text-gray-600 text-center py-4">No recent donations found.</p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Donor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campaign</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($recentDonations as $donation): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo $donation['is_anonymous'] ? 'Anonymous' : $donation['username']; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900"><?php echo $donation['campaign_title']; ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 font-medium"><?php echo number_format($donation['amount'], 2); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500"><?php echo date('M d, Y H:i', strtotime($donation['donation_date'])); ?></div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
include '../admin/includes/admin-footer.php';
?>
