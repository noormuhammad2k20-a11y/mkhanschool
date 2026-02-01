<?php
// db.php (As provided by you)

// Start session only if not already started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Database configuration
$host = "127.0.0.1";
$port = 3307;
$user = "root";
$pass = "";
$db  = "school_db";

// Create connection
$conn = new mysqli($host, $user, $pass, $db, $port);

// Check connection
if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

// Function to protect pages (not used in this specific system, but kept)
function check_login() {
    if(!isset($_SESSION['admin_id'])){
        header("Location: index.php");
        exit;
    }
}
?>