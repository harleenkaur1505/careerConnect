<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "career_portal";

// File upload configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx']);

// Security configuration
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_SPECIAL_CHARS', true);
define('PASSWORD_REQUIRE_NUMBERS', true);
define('PASSWORD_REQUIRE_UPPERCASE', true);

// Function to establish database connection
function getDBConnection() {
    global $servername, $username, $password, $dbname;
    
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        // Set charset to prevent encoding issues
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}

// Function to create tables if they don't exist
function createTables($conn) {
    // Candidates table
    $sql = "CREATE TABLE IF NOT EXISTS candidates (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        skills TEXT,
        resume_path VARCHAR(255),
        submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        die("Error creating candidates table: " . $conn->error);
    }
    
    // Jobs table
    $sql = "CREATE TABLE IF NOT EXISTS jobs (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        company VARCHAR(255) NOT NULL,
        location VARCHAR(255) NOT NULL,
        type VARCHAR(50) NOT NULL,
        description TEXT NOT NULL,
        requirements TEXT NOT NULL,
        salary VARCHAR(100),
        posted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expiry_date DATE,
        is_active BOOLEAN DEFAULT TRUE
    )";
    
    if (!$conn->query($sql)) {
        die("Error creating jobs table: " . $conn->error);
    }
    
    // Applications table
    $sql = "CREATE TABLE IF NOT EXISTS applications (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        candidate_id INT(11) NOT NULL,
        job_id INT(11) NOT NULL,
        status VARCHAR(20) DEFAULT 'pending',
        application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($sql)) {
        die("Error creating applications table: " . $conn->error);
    }
}

// Function to validate password strength
function validatePassword($password) {
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long";
    }
    
    if (PASSWORD_REQUIRE_SPECIAL_CHARS && !preg_match('/[^A-Za-z0-9]/', $password)) {
        return "Password must contain at least one special character";
    }
    
    if (PASSWORD_REQUIRE_NUMBERS && !preg_match('/[0-9]/', $password)) {
        return "Password must contain at least one number";
    }
    
    if (PASSWORD_REQUIRE_UPPERCASE && !preg_match('/[A-Z]/', $password)) {
        return "Password must contain at least one uppercase letter";
    }
    
    return true;
}

// Function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to generate secure token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// Function to validate file upload
function validateFileUpload($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return "Error uploading file";
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return "File size exceeds maximum limit of " . (MAX_FILE_SIZE / 1024 / 1024) . "MB";
    }
    
    $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileType, ALLOWED_FILE_TYPES)) {
        return "Invalid file type. Allowed types: " . implode(', ', ALLOWED_FILE_TYPES);
    }
    
    return true;
}

// Function to handle file upload
function handleFileUpload($file, $prefix = '') {
    if (!file_exists(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }
    
    $fileName = $prefix . uniqid() . '_' . basename($file['name']);
    $targetPath = UPLOAD_DIR . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $targetPath;
    }
    
    return false;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Function to safely redirect
function safeRedirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
        exit();
    } else {
        echo "<script>window.location.href='$url';</script>";
        exit();
    }
}
?> 