<?php
// Database connection configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'farmconnect');

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "<h1 style='color: green;'>✅ Database Connection Successful!</h1>";
    echo "<p>Connected to database: <strong>" . DB_NAME . "</strong></p>";
    echo "<p>Host: " . DB_HOST . "</p>";
    echo "<p>User: " . DB_USER . "</p>";
    
    // Test query
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    echo "<p>Users in database: " . $row['count'] . "</p>";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<h1 style='color: red;'>❌ Connection Failed!</h1>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
