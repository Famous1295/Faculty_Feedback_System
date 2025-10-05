<?php
// update_database.php - Safe database schema updater
include('db.php');

echo "<div style='font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; min-height: 100vh;'>";
echo "<div style='max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>";
echo "<h2 style='color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;'>Database Update Script</h2>";

// Function to check if column exists
function columnExists($conn, $table, $column) {
    $result = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    return $result->num_rows > 0;
}

// Function to check if table exists
function tableExists($conn, $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result->num_rows > 0;
}

$updates = [
    "faculty" => [
        ["column" => "is_active", "query" => "ALTER TABLE faculty ADD COLUMN is_active BOOLEAN DEFAULT TRUE", "description" => "Added is_active to faculty"],
        ["column" => "email", "query" => "ALTER TABLE faculty ADD COLUMN email VARCHAR(255)", "description" => "Added email to faculty"]
    ],
    "students" => [
        ["column" => "is_active", "query" => "ALTER TABLE students ADD COLUMN is_active BOOLEAN DEFAULT TRUE", "description" => "Added is_active to students"]
    ],
    "feedback" => [
        ["column" => "submitted_at", "query" => "ALTER TABLE feedback ADD COLUMN submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP", "description" => "Added submitted_at to feedback"],
        ["column" => "comments", "query" => "ALTER TABLE feedback ADD COLUMN comments TEXT", "description" => "Added comments to feedback"]
    ]
];

foreach($updates as $table => $columns) {
    if (!tableExists($conn, $table)) {
        echo "<p style='color: red;'>❌ Table '$table' does not exist!</p>";
        continue;
    }
    
    foreach($columns as $column_info) {
        $column = $column_info['column'];
        $query = $column_info['query'];
        $description = $column_info['description'];
        
        if(columnExists($conn, $table, $column)) {
            echo "<p style='color: orange;'>⚠️ $description - Column already exists</p>";
        } else {
            if($conn->query($query)) {
                echo "<p style='color: green;'>✅ $description - SUCCESS</p>";
            } else {
                echo "<p style='color: red;'>❌ $description - ERROR: " . $conn->error . "</p>";
            }
        }
    }
}

// Check current database structure
echo "<h3 style='color: #333; margin-top: 30px;'>Current Database Structure</h3>";

$tables = ['admin', 'sections', 'faculty', 'students', 'feedback'];
foreach($tables as $table) {
    if(tableExists($conn, $table)) {
        echo "<div style='margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 5px;'>";
        echo "<strong>Table: $table</strong><br>";
        $result = $conn->query("DESCRIBE $table");
        while($row = $result->fetch_assoc()) {
            echo "&nbsp;&nbsp;📌 " . $row['Field'] . " (" . $row['Type'] . ")<br>";
        }
        echo "</div>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' does not exist!</p>";
    }
}

echo "<div style='margin-top: 30px; padding: 15px; background: #d4edda; border-radius: 5px;'>";
echo "<strong>✅ Database check completed!</strong><br>";
echo "<a href='home.php' style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Go to Home</a>";
echo "</div>";

echo "</div></div>";
?>