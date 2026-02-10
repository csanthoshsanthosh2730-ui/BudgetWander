<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "budgetwander_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

// Get form data
$budget = isset($_POST['budget']) ? intval($_POST['budget']) : 10000;
$duration = isset($_POST['duration']) ? intval($_POST['duration']) : 3;
$city = isset($_POST['city']) ? $_POST['city'] : 'erode';
$travel_style = isset($_POST['travel_style']) ? $_POST['travel_style'] : 'budget';
$interests = isset($_POST['interests']) ? json_decode($_POST['interests']) : ['adventure', 'nature'];

// Convert city name to proper case
$city_names = [
    'erode' => 'Erode',
    'chennai' => 'Chennai',
    'coimbatore' => 'Coimbatore',
    'madurai' => 'Madurai',
    'trichy' => 'Trichy',
    'salem' => 'Salem',
    'vellore' => 'Vellore',
    'thoothukudi' => 'Thoothukudi'
];
$current_city = isset($city_names[$city]) ? $city_names[$city] : 'Erode';

// AI Logic to determine destination based on interests and budget
$destination = '';
$description = '';
$total_cost = 0;
$transport = '';
$stay = '';

// Destination suggestions based on interests
$destinations = [
    'adventure' => [
        'name' => 'Kodaikanal',
        'description' => 'A high-altitude adventure focused on trekking, forest trails, and scenic viewpoints in the "Princess of Hill Stations", optimized for budget travelers.',
        'base_cost' => 3500
    ],
    'nature' => [
        'name' => 'Ooty',
        'description' => 'Queen of Hill Stations with botanical gardens, tea plantations, and nature trails in the Nilgiri Mountains.',
        'base_cost' => 4000
    ],
    'tamil-cuisine' => [
        'name' => 'Chettinad Region',
        'description' => 'Culinary journey through the heart of Tamil cuisine, known for its spicy, aromatic dishes and heritage mansions.',
        'base_cost' => 4500
    ],
    'temples' => [
        'name' => 'Madurai',
        'description' => 'Temple town centered around the magnificent Meenakshi Amman Temple, with rich cultural heritage.',
        'base_cost' => 3000
    ],
    'coastal' => [
        'name' => 'Rameswaram & Dhanushkodi',
        'description' => 'Coastal exploration of temple town and ghost town with pristine beaches and religious significance.',
        'base_cost' => 3800
    ],
    'spiritual' => [
        'name' => 'Tiruvannamalai',
        'description' => 'Spiritual retreat centered around Arunachala Hill and the ancient Arunachaleswarar Temple.',
        'base_cost' => 3200
    ],
    'photography' => [
        'name' => 'Kanyakumari',
        'description' => 'Where three seas meet, offering spectacular sunrise/sunset views and colorful fishing villages.',
        'base_cost' => 4200
    ]
];

// Determine primary interest for destination selection
$primary_interest = count($interests) > 0 ? $interests[0] : 'adventure';
if (isset($destinations[$primary_interest])) {
    $destination = $destinations[$primary_interest]['name'];
    $description = $destinations[$primary_interest]['description'];
    $total_cost = $destinations[$primary_interest]['base_cost'];
} else {
    // Default destination
    $destination = 'Kodaikanal';
    $description = 'A high-altitude adventure focused on trekking, forest trails, and scenic viewpoints in the "Princess of Hill Stations".';
    $total_cost = 3500;
}

// Adjust cost based on duration
$total_cost = $total_cost + ($duration - 3) * 800;

// Adjust cost based on travel style
if ($travel_style === 'standard') {
    $total_cost = $total_cost * 1.5;
} elseif ($travel_style === 'luxury') {
    $total_cost = $total_cost * 2.5;
}

// Round to nearest 100
$total_cost = round($total_cost / 100) * 100;

// Ensure cost doesn't exceed budget
if ($total_cost > $budget * 0.9) {
    $total_cost = $budget * 0.9;
    $total_cost = round($total_cost / 100) * 100;
}

// Transport options
$transport_options = [
    'Erode' => 'TNSTC (Tamil Nadu State Transport Corporation) direct bus from Erode to ' . $destination . '.',
    'Chennai' => 'Overnight train from Chennai to nearest station, then bus to ' . $destination . '.',
    'Coimbatore' => 'Direct bus or shared taxi from Coimbatore to ' . $destination . '.',
    'Madurai' => 'Direct bus or taxi from Madurai to ' . $destination . '.',
    'Trichy' => 'Direct bus from Trichy to ' . $destination . '.',
    'Salem' => 'TNSTC bus from Salem to ' . $destination . '.',
    'Vellore' => 'Bus to Chennai then connect to ' . $destination . '.',
    'Thoothukudi' => 'Train to Madurai then bus to ' . $destination . '.'
];

$transport = isset($transport_options[$current_city]) ? $transport_options[$current_city] : $transport_options['Erode'];

// Stay options based on travel style
if ($travel_style === 'budget') {
    $stay = 'Budget Dormitory/Youth Hostel in ' . $destination . '.';
} elseif ($travel_style === 'standard') {
    $stay = 'Standard 3-star hotel or homestay in ' . $destination . '.';
} else {
    $stay = 'Luxury resort or boutique hotel in ' . $destination . '.';
}

// Generate itinerary based on duration
$itinerary = [];
$day_cost = $total_cost / $duration;

for ($day = 1; $day <= $duration; $day++) {
    $activities = [];
    $food = [];
    
    // Day 1 activities
    if ($day === 1) {
        $activities = ['Arrival and check-in', 'Rent a bicycle to explore local area', 'Evening walk to sunset viewpoint'];
        $food = ['Breakfast at ' . $current_city . ' Bus Stand', 'Local South Indian Thali for Lunch', 'Street-side dinner with local specialties'];
    }
    // Day 2 activities
    elseif ($day === 2) {
        if (in_array('adventure', $interests) || in_array('nature', $interests)) {
            $activities = ['Morning trek to nearby hills/forest', 'Visit to main tourist attractions', 'Boating in lake (if available)'];
        } else if (in_array('temples', $interests) || in_array('spiritual', $interests)) {
            $activities = ['Morning temple visit and prayers', 'Heritage walk through old town', 'Evening aarti ceremony'];
        } else {
            $activities = ['Explore local markets and shops', 'Visit to cultural museum/heritage site', 'Relaxing evening at accommodation'];
        }
        $food = ['Hotel breakfast', 'Local restaurant for lunch', 'Try street food for dinner'];
    }
    // Other days
    else {
        if ($destination === 'Kodaikanal') {
            $activities = ['Visit to Coaker\'s Walk for panoramic views', 'Explore Pine Forest', 'Shopping for local crafts and chocolates'];
        } else if ($destination === 'Ooty') {
            $activities = ['Visit Botanical Gardens', 'Toy train ride', 'Tea plantation tour'];
        } else if ($destination === 'Chettinad Region') {
            $activities = ['Heritage mansion tour', 'Cooking class for Chettinad cuisine', 'Visit local artisan workshops'];
        } else {
            $activities = ['Explore off-the-beaten-path locations', 'Photography session at scenic spots', 'Relax and enjoy local culture'];
        }
        $food = ['Breakfast at local eatery', 'Traditional Tamil meal for lunch', 'Farewell dinner with special dishes'];
    }
    
    $itinerary[] = [
        'day' => $day,
        'cost' => round($day_cost),
        'activities' => $activities,
        'food' => $food
    ];
}

// Save plan to database
$interests_str = implode(', ', $interests);
$itinerary_str = json_encode($itinerary);

$sql = "INSERT INTO travel_plans (budget, duration, current_city, interests, travel_style, destination, total_cost, transport, stay, itinerary) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iissssdsss", $budget, $duration, $current_city, $interests_str, $travel_style, $destination, $total_cost, $transport, $stay, $itinerary_str);

if ($stmt->execute()) {
    $plan_id = $stmt->insert_id;
} else {
    // Continue even if save fails
    $plan_id = 0;
}

$stmt->close();

// Prepare response
$response = [
    'destination' => $destination . ', Tamil Nadu',
    'description' => $description,
    'total_cost' => $total_cost,
    'transport' => $transport,
    'stay' => $stay,
    'itinerary' => $itinerary,
    'plan_id' => $plan_id,
    'travel_style' => $travel_style,
    'current_city' => $current_city
];

echo json_encode($response);

$conn->close();
?>