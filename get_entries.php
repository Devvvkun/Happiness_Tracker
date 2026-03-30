<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Fixed SQL query to match your actual table columns
$sql = "SELECT id, entry_date as date, 
        sleep_hours as sleep, exercise_minutes as exercise, 
        work_hours as work, screen_hours as screen, social_hours as social, 
        stress_level as stress, happiness_level as happiness, 
        mood_emoji, mood_score
        FROM daily_entries 
        WHERE user_id = ? 
        ORDER BY entry_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit();
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$entries = [];
while ($row = $result->fetch_assoc()) {
    // Add empty notes field for compatibility
    $row['notes'] = '';
    $row['mood_factors'] = '';
    $row['mood_change_detected'] = 0;
    $entries[] = $row;
}

// Calculate streak function
function calculateStreak($entries) {
    if (empty($entries)) return 0;
    
    $streak = 0;
    $today = new DateTime();
    $today->setTime(0, 0, 0);
    
    foreach ($entries as $entry) {
        $entryDate = new DateTime($entry['date']);
        $entryDate->setTime(0, 0, 0);
        $diff = $today->diff($entryDate)->days;
        
        if ($diff === $streak) {
            $streak++;
        } else {
            break;
        }
    }
    
    return $streak;
}

$streak = calculateStreak($entries);

// Send single JSON response
echo json_encode([
    'success' => true, 
    'entries' => $entries, 
    'streak' => $streak
]);

$stmt->close();
$conn->close();
?>