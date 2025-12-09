<?php
// This script fetches pet data from APIs and saves it to pets.json

header('Content-Type: application/json');

$outputFile = '../pets.json';

try {
    // Fetch pet data using the same functions from get_pets.php
    $pets = [];
    
    // 1. Fetch dog images and data
    echo json_encode(['status' => 'fetching', 'message' => 'Fetching dog data...']);
    flush();
    
    $dogImages = fetchDogImages();
    if ($dogImages) {
        $pets = array_merge($pets, $dogImages);
    }
    
    // 2. Fetch cat images and data
    echo json_encode(['status' => 'fetching', 'message' => 'Fetching cat data...']);
    flush();
    
    $catImages = fetchCatImages();
    if ($catImages) {
        $pets = array_merge($pets, $catImages);
    }
    
    if (empty($pets)) {
        throw new Exception("Failed to fetch pet data from APIs");
    }
    
    // Save to JSON file
    $jsonContent = json_encode($pets, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    file_put_contents($outputFile, $jsonContent);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Pet data saved successfully',
        'petCount' => count($pets),
        'file' => $outputFile,
        'dogs' => count(array_filter($pets, fn($p) => $p['type'] === 'Dog')),
        'cats' => count(array_filter($pets, fn($p) => $p['type'] === 'Cat'))
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

function fetchDogImages() {
    try {
        $response = @file_get_contents('https://dog.ceo/api/breeds/list/all');
        $data = json_decode($response, true);
        
        if ($data && $data['status'] === 'success') {
            $breeds = array_keys($data['message']);
            $selectedBreeds = array_slice($breeds, 0, 6);
            
            $pets = [];
            $id = 1;
            $sizes = ['Small', 'Medium', 'Large'];
            $dogBreedNames = [
                'affenpinscher' => 'Affenpinscher',
                'african' => 'African Wild Dog',
                'airedale' => 'Airedale Terrier',
                'akita' => 'Akita',
                'appenzeller' => 'Appenzeller Sennenhund',
                'australian' => 'Australian Kelpie',
                'labrador' => 'Labrador Retriever',
                'golden' => 'Golden Retriever',
                'german' => 'German Shepherd',
                'bulldog' => 'Bulldog',
                'poodle' => 'Poodle',
                'beagle' => 'Beagle',
                'yorkshire' => 'Yorkshire Terrier',
                'husky' => 'Siberian Husky'
            ];
            
            foreach ($selectedBreeds as $breed) {
                $imageResponse = @file_get_contents("https://dog.ceo/api/breed/{$breed}/images/random");
                $imageData = json_decode($imageResponse, true);
                
                if ($imageData && $imageData['status'] === 'success') {
                    $fullBreedName = $dogBreedNames[$breed] ?? ucfirst(str_replace('-', ' ', $breed));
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
        }
    } catch (Exception $e) {
        error_log('Dog API error: ' . $e->getMessage());
    }
    
    return [];
}

function fetchCatImages() {
    try {
        $response = @file_get_contents('https://api.thecatapi.com/v1/images/search?limit=10');
        $data = json_decode($response, true);
        
        if (is_array($data) && count($data) > 0) {
            $pets = [];
            $id = 7;
            $sizes = ['Small', 'Medium'];
            $breeds = ['Tabby', 'Siamese', 'Persian', 'Bengal', 'Maine Coon', 'Ragdoll', 'British Shorthair', 'Calico', 'Manx', 'Sphynx'];
            
            foreach ($data as $index => $catData) {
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
        }
    } catch (Exception $e) {
        error_log('Cat API error: ' . $e->getMessage());
    }
    
    return [];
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
