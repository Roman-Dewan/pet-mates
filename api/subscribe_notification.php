<?php
// Subscribe to pet availability notifications
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    // Get the JSON data from request body
    $input = file_get_contents('php://input');
    $subscriptionData = json_decode($input, true);
    
    if (!$subscriptionData || !isset($subscriptionData['email'])) {
        throw new Exception('Invalid subscription data');
    }
    
    $email = $subscriptionData['email'];
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address');
    }
    
    // Get or create subscriptions file
    $subscriptionsFile = '../data/subscriptions.json';
    $dataDir = '../data';
    
    // Create data directory if it doesn't exist
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }
    
    // Load existing subscriptions
    $subscriptions = [];
    if (file_exists($subscriptionsFile)) {
        $json = file_get_contents($subscriptionsFile);
        $subscriptions = json_decode($json, true) ?: [];
    }
    
    // Check if email already subscribed
    $emailExists = false;
    foreach ($subscriptions as &$sub) {
        if ($sub['email'] === $email) {
            $emailExists = true;
            $sub['subscribedAt'] = $subscriptionData['subscribedAt'];
            $sub['interestedIn'] = $subscriptionData['interestedIn'];
            break;
        }
    }
    
    // If new subscription, add it
    if (!$emailExists) {
        $subscriptions[] = [
            'email' => $email,
            'interestedIn' => $subscriptionData['interestedIn'],
            'subscribedAt' => $subscriptionData['subscribedAt'],
            'notified' => false
        ];
    }
    
    // Save to file
    $jsonContent = json_encode($subscriptions, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if (file_put_contents($subscriptionsFile, $jsonContent) === false) {
        throw new Exception('Failed to save subscription');
    }
    
    // In a real scenario, you'd send a confirmation email here
    // mail($email, "Subscription Confirmed - Pet Adoption Finder", 
    //     "Thank you for subscribing! We'll notify you when we have matching pets.");
    
    echo json_encode([
        'success' => true,
        'message' => 'Successfully subscribed to notifications',
        'email' => $email
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
