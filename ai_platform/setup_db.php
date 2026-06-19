<?php
// Helper script to create database from database.sql
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL without specifying a database
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Read and execute SQL file
    $sql = file_get_contents(__DIR__ . '/database.sql');
    
    // Execute multiple statements
    if ($conn->multi_query($sql)) {
        echo "<h2 style='color:green;'>✅ Database Created Successfully!</h2>";
        echo "<p>The <strong>ai_platform</strong> database and <strong>users</strong> table have been created.</p>";
        echo "<p><a href='index.php' style='color:blue;'>Return to Home</a></p>";
    } else {
        echo "<h2 style='color:red;'>❌ Error Creating Database</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "<h2 style='color:red;'>❌ Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
