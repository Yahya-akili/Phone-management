<?php
// Improved CORS headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Max-Age: 3600");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "phone_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Helper functions
function validateInput($input) {
    $input = trim($input);
    $input = strip_tags($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

function sanitizePhoneData($data) {
    $sanitized = [];
    foreach ($data as $key => $value) {
        if ($key === 'price' || $key === 'id') {
            $sanitized[$key] = is_numeric($value) ? floatval($value) : 0;
        } else {
            $sanitized[$key] = validateInput($value);
        }
    }
    return $sanitized;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle different request methods
switch ($method) {
    case 'GET':
        getPhones();
        break;
    case 'POST':
        addPhone();
        break;
    case 'PUT':
        updatePhone();
        break;
    case 'DELETE':
        deletePhone();
        break;
    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
        break;
}

function getPhones() {
    global $conn;
    
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    
    $sql = "SELECT * FROM phones";
    
    if ($search) {
        $search = $conn->real_escape_string($search);
        $sql .= " WHERE name LIKE '%$search%' OR brand LIKE '%$search%' OR specs LIKE '%$search%'";
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    $phones = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Ensure all required fields exist
            $row['id'] = intval($row['id']);
            $row['price'] = floatval($row['price']);
            $row['image_url'] = $row['image_url'] ?? '';
            $phones[] = $row;
        }
    }
    
    echo json_encode($phones);
}

function addPhone() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['name']) || !isset($data['brand']) || !isset($data['price']) || !isset($data['specs'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing required fields"]);
        return;
    }
    
    $data = sanitizePhoneData($data);
    
    $name = $conn->real_escape_string($data['name']);
    $brand = $conn->real_escape_string($data['brand']);
    $price = floatval($data['price']);
    $image_url = isset($data['image_url']) ? $conn->real_escape_string($data['image_url']) : '';
    $specs = $conn->real_escape_string($data['specs']);
    
    $sql = "INSERT INTO phones (name, brand, price, image_url, specs) 
            VALUES ('$name', '$brand', $price, '$image_url', '$specs')";
    
    if ($conn->query($sql) === TRUE) {
        $newId = $conn->insert_id;
        echo json_encode([
            "message" => "Phone added successfully",
            "id" => $newId
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error: " . $conn->error]);
    }
}

function updatePhone() {
    global $conn;
    
    // Get the raw input data
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    // Log the received data for debugging
    error_log("Update request received: " . $input);
    
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['brand']) || 
        !isset($data['price']) || !isset($data['specs'])) {
        http_response_code(400);
        echo json_encode([
            "error" => "Missing required fields",
            "received" => $data
        ]);
        return;
    }
    
    $data = sanitizePhoneData($data);
    
    $id = intval($data['id']);
    $name = $conn->real_escape_string($data['name']);
    $brand = $conn->real_escape_string($data['brand']);
    $price = floatval($data['price']);
    $image_url = isset($data['image_url']) ? $conn->real_escape_string($data['image_url']) : '';
    $specs = $conn->real_escape_string($data['specs']);
    
    // Check if phone exists
    $checkSql = "SELECT id FROM phones WHERE id = $id";
    $checkResult = $conn->query($checkSql);
    
    if ($checkResult->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Phone not found with ID: $id"]);
        return;
    }
    
    $sql = "UPDATE phones SET 
            name = '$name', 
            brand = '$brand', 
            price = $price, 
            image_url = '$image_url',
            specs = '$specs',
            updated_at = CURRENT_TIMESTAMP
            WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode([
            "message" => "Phone updated successfully",
            "affected_rows" => $conn->affected_rows
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Database error: " . $conn->error]);
    }
}

function deletePhone() {
    global $conn;
    
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Missing phone ID"]);
        return;
    }
    
    $id = intval($data['id']);
    
    $sql = "DELETE FROM phones WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        if ($conn->affected_rows > 0) {
            echo json_encode(["message" => "Phone deleted successfully"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Phone not found"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Error: " . $conn->error]);
    }
}

$conn->close();
?>
