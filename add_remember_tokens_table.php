<?php
// Connect to the database using the same connection settings as your application
require_once 'includes/db_connection.php';

echo "Starting to create remember_tokens table...\n";

// Check if the table already exists
$checkTableSQL = "SHOW TABLES LIKE 'remember_tokens'";
$result = mysqli_query($conn, $checkTableSQL);

if (mysqli_num_rows($result) > 0) {
    echo "The remember_tokens table already exists. No action needed.\n";
} else {
    // SQL to create the table
    $sql = "CREATE TABLE IF NOT EXISTS remember_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(255) NOT NULL,
        expiry DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        echo "The remember_tokens table was created successfully!\n";
    } else {
        echo "Error creating table: " . mysqli_error($conn) . "\n";
    }
}

// Close the connection
mysqli_close($conn);
echo "Done.\n";
?> 