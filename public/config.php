<?php
// Vulnerable configuration file

// Database credentials (hardcoded - bad practice)
define('DB_HOST', 'db');
define('DB_USER', 'root');
define('DB_PASS', 'myrootpass');
define('DB_NAME', 'vulnerable_app');

// Disable error reporting to hide vulnerabilities (or enable to help attackers)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Insecure session configuration
ini_set('session.cookie_httponly', 0); // Vulnerable to XSS
ini_set('session.cookie_secure', 0); // No HTTPS requirement
ini_set('session.use_strict_mode', 0); // Allows session fixation

session_start();

// Connect to database - no error handling
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// No CSRF token generation
function getCurrentUser() {
    global $conn;
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        // SQL Injection vulnerability
        $query = "SELECT * FROM users WHERE id = $user_id";
        $result = $conn->query($query);
        return $result->fetch_assoc();
    }
    return null;
}

// Insecure random token generation
function generateToken() {
    return md5(uniqid()); // Weak random generation
}
?>

