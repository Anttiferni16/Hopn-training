<?php
// Database configuration for testing
// Using SQLite for local development (no MySQL required)

try {
    // Create SQLite database file
    $db_path = __DIR__ . '/../internconnect.db';
    
    // Create PDO instance with SQLite
    $pdo = new PDO("sqlite:$db_path");
    
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Enable foreign keys
    $pdo->exec('PRAGMA foreign_keys = ON');
    
} catch(PDOException $e) {
    // Log error (in production, log to file instead of displaying)
    error_log("Database connection failed: " . $e->getMessage());
    
    // Display user-friendly error message
    die("Database connection failed. Please try again later.");
}

// Function to create database tables if they don't exist
function createTables($pdo) {
    try {
        // Create applications table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS applications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT NOT NULL,
                program_type TEXT CHECK(program_type IN ('Tech', 'Non-Tech')) NOT NULL,
                specialization TEXT NOT NULL,
                duration TEXT CHECK(duration IN ('3 months', '6 months')) NOT NULL,
                english_level TEXT NOT NULL,
                cv_filename TEXT NOT NULL,
                status TEXT CHECK(status IN ('Pending', 'Reviewed', 'Paid', 'Incomplete')) DEFAULT 'Pending',
                payment_date TEXT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // Create indexes for better performance
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_status ON applications(status)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_program_type ON applications(program_type)");
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_created_at ON applications(created_at)");
        
        return true;
    } catch (PDOException $e) {
        error_log("Table creation failed: " . $e->getMessage());
        return false;
    }
}

// Create tables if they don't exist
createTables($pdo);
?> 