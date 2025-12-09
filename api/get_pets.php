<?php
// Set the content type header to application/json
header('Content-Type: application/json');
// Prevent browser caching - force fresh data on every load
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

// Try to fetch real pet data from APIs, fallback to static JSON
$pets = fetchPetData();
echo json_encode($pets);

function fetchPetData() {
    // First, try to load from cached JSON file (fast and reliable)
    $json_file = '../pets.json';
    if (file_exists($json_file)) {
        $json_data = file_get_contents($json_file);
        $pets = json_decode($json_data, true);
        if (!empty($pets) && !isset($pets['error'])) {
            return $pets;
        }
    }
    
    // If cache doesn't exist or is invalid, try to fetch from APIs with timeout
    $pets = [];
    
    // Set timeout for API requests (3 seconds max per request)
    $context = stream_context_create([
        'http' => ['timeout' => 3],
        'https' => ['timeout' => 3]
    ]);
    
    // 1. Fetch dog images and data from Dog CEO API
    $dogImages = fetchDogImages($context);
    if (!empty($dogImages)) {
        $pets = array_merge($pets, $dogImages);
    }
    
    // 2. Fetch cat images and data from Cat API
    $catImages = fetchCatImages($context);
    if (!empty($catImages)) {
        $pets = array_merge($pets, $catImages);
    }
    
    // Save to cache for future use if we got data
    if (!empty($pets)) {
        file_put_contents($json_file, json_encode($pets, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return $pets;
    }
    
    return ["error" => "Failed to load pet data. Please try again later."];
}

function fetchDogImages($context) {
    try {
        $response = @file_get_contents('https://dog.ceo/api/breeds/list/all', false, $context);
        if (!$response) return [];
        
        $data = json_decode($response, true);
        
        if (!$data || $data['status'] !== 'success') {
            return [];
        }
        
        $breeds = array_keys($data['message']);
        $selectedBreeds = array_slice($breeds, 0, 6);
        
        $pets = [];
        $id = 1;
        $sizes = ['Small', 'Medium', 'Large'];
        
        foreach ($selectedBreeds as $breed) {
            $imageResponse = @file_get_contents("https://dog.ceo/api/breed/{$breed}/images/random", false, $context);
            if (!$imageResponse) continue;
            
            $imageData = json_decode($imageResponse, true);
            
            if ($imageData && $imageData['status'] === 'success') {
                $fullBreedName = ucfirst(str_replace('-', ' ', $breed));
                $pets[] = [
                    'id' => $id++,
                    'name' => generatePetName('dog'),
                    'type' => 'Dog',
                    'breed' => $fullBreedName,
                    'age' => rand(1, 8),
                    'size' => $sizes[array_rand($sizes)],
                    'location' => 'Shelter Available',
                    'image' => $imageData['message'],
                    'description' => 'A wonderful dog waiting for a loving home. Friendly, energetic, and ready to be your companion!'
                ];
            }
        }
        
        return $pets;
    } catch (Exception $e) {
        error_log('Dog API error: ' . $e->getMessage());
        return [];
    }
}

function fetchCatImages($context) {
    try {
        $response = @file_get_contents('https://api.thecatapi.com/v1/images/search?limit=10', false, $context);
        if (!$response) return [];
        
        $data = json_decode($response, true);
        
        if (!is_array($data) || empty($data)) {
            return [];
        }
        
        $pets = [];
        $id = 7;
        $sizes = ['Small', 'Medium'];
        $breeds = ['Tabby', 'Siamese', 'Persian', 'Bengal', 'Maine Coon', 'Ragdoll', 'British Shorthair', 'Calico', 'Manx', 'Sphynx'];
        
        foreach ($data as $index => $catData) {
            if (!isset($catData['url'])) continue;
            
            $pets[] = [
                'id' => $id++,
                'name' => generatePetName('cat'),
                'type' => 'Cat',
                'breed' => $breeds[$index % count($breeds)] . ' Cat',
                'age' => rand(1, 5),
                'size' => $sizes[array_rand($sizes)],
                'location' => 'Shelter Available',
                'image' => $catData['url'],
                'description' => 'A beautiful cat looking for a cozy home. Independent, affectionate, and perfect for any household!'
            ];
        }
        
        return $pets;
    } catch (Exception $e) {
        error_log('Cat API error: ' . $e->getMessage());
        return [];
    }
}

function generatePetName($type) {
    $dogNames = ['Buddy', 'Max', 'Charlie', 'Daisy', 'Luna', 'Rocky', 'Bella', 'Tucker', 'Bailey', 'Duke', 'Cooper', 'Bentley', 'Rex', 'Scout'];
    $catNames = ['Whiskers', 'Mittens', 'Shadow', 'Lucy', 'Pepper', 'Smokey', 'Ginger', 'Salem', 'Felix', 'Milo', 'Nala', 'Simba', 'Cleo', 'Tiger'];
    
    if ($type === 'dog') {
        return $dogNames[array_rand($dogNames)];
    } else {
        return $catNames[array_rand($catNames)];
    }
}
?>
