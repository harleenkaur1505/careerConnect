<?php
// Set error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include config file with database parameters
require_once 'config.php';

// Test database connection
echo "<h2>Database Connection Test</h2>";

try {
    // Get connection using the function from config.php
    $conn = getDBConnection();
    echo "<p style='color:green'>✅ Database connection successful!</p>";
    
    // Test if tables exist
    $tables = ['candidates', 'jobs', 'applications'];
    echo "<h3>Checking database tables:</h3>";
    $all_tables_exist = true;
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "<p style='color:green'>✅ Table '$table' exists</p>";
        } else {
            $all_tables_exist = false;
            echo "<p style='color:red'>❌ Table '$table' does not exist</p>";
        }
    }
    
    if (!$all_tables_exist) {
        echo "<p><a href='setup_database.php' style='color:blue'>Click here</a> to run the database setup script.</p>";
    } else {
        // Check row counts in tables
        echo "<h3>Table row counts:</h3>";
        foreach ($tables as $table) {
            $result = $conn->query("SELECT COUNT(*) as count FROM $table");
            $row = $result->fetch_assoc();
            echo "<p>Table '$table' contains {$row['count']} records</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database settings in config.php:</p>";
    echo "<ul>";
    echo "<li>Server: $servername</li>";
    echo "<li>Username: $username</li>";
    echo "<li>Database name: $dbname</li>";
    echo "</ul>";
    echo "<p>Make sure MySQL service is running and the database exists.</p>";
}
?>
