<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change this to your database username
define('DB_PASS', ''); // Change this to your database password
define('DB_NAME', 'phone_management');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Function to fetch all phones grouped by brand
function getPhonesByBrand() {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM phones ORDER BY 
            CASE brand 
                WHEN 'Samsung' THEN 1
                WHEN 'iPhone' THEN 2
                WHEN 'Tecno' THEN 3
                WHEN 'Infinix' THEN 4
                WHEN 'Huawei' THEN 5
                WHEN 'Google Pixel' THEN 6
                ELSE 7
            END, name";
    
    $result = $conn->query($sql);
    $phones = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $phones[] = $row;
        }
    }
    
    $conn->close();
    return $phones;
}

// Function to get unique brands
function getBrands() {
    $conn = getDBConnection();
    
    $sql = "SELECT DISTINCT brand FROM phones ORDER BY brand";
    $result = $conn->query($sql);
    $brands = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $brands[] = $row['brand'];
        }
    }
    
    $conn->close();
    return $brands;
}
?>
