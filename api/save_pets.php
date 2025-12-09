<?php
// Save pets inventory to JSON file
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    // Get the JSON data from request body
    $input = file_get_contents('php://input');
    $petsData = json_decode($input, true);
    
    if (!is_array($petsData)) {
        throw new Exception('Invalid JSON data');
    }
    
    // Save to pets.json
    $json_file = '../pets.json';
    $jsonContent = json_encode($petsData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    
    if (file_put_contents($json_file, $jsonContent) === false) {
        throw new Exception('Failed to write to file');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Inventory updated successfully',
        'petCount' => count($petsData)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
