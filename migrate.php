<?php
// Database Migration Script
echo "Starting database migration...\n";

// Connect to MySQL without database first
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to MySQL server.\n";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create database if not exists
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS restaurant");
    echo "Database 'restaurant' created or already exists.\n";
} catch(PDOException $e) {
    echo "Error creating database: " . $e->getMessage() . "\n";
}

// Connect to the restaurant database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=restaurant", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to restaurant database.\n";
} catch(PDOException $e) {
    die("Connection to restaurant database failed: " . $e->getMessage());
}

// Read and execute SQL file
$sqlFile = __DIR__ . '/database.sql';
if (!file_exists($sqlFile)) {
    die("SQL file not found: $sqlFile\n");
}

$sql = file_get_contents($sqlFile);
if ($sql === false) {
    die("Error reading SQL file.\n");
}

// Split SQL into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
$successCount = 0;
$errorCount = 0;

foreach ($statements as $statement) {
    if (empty($statement)) continue;
    
    try {
        $pdo->exec($statement);
        $successCount++;
        echo "Executed: " . substr($statement, 0, 50) . "...\n";
    } catch(PDOException $e) {
        $errorCount++;
        echo "Error: " . $e->getMessage() . "\n";
        echo "Statement: " . substr($statement, 0, 100) . "...\n";
    }
}

echo "\nMigration completed!\n";
echo "Success: $successCount statements\n";
echo "Errors: $errorCount statements\n";

// Verify tables were created
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "\nTables created: " . implode(', ', $tables) . "\n";
} catch(PDOException $e) {
    echo "Error verifying tables: " . $e->getMessage() . "\n";
}

echo "\nMigration script finished. You can now access your system at: http://localhost/myProject\n";
?>
