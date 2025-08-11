<?php
// Database connection details
$host = 'localhost';        // Usually localhost
$dbname = 'sanasa_bank';    // Your database name
$user = 'root';             // Your DB username
$pass = '';                 // Your DB password

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    // Set error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic validation
    if (!$name || !$email || !$message) {
        die("Please fill in all required fields.");
    }

    // Insert data into table
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);

    // Redirect or show success message
    echo "Thank you for contacting us! We'll get back to you soon.";
} else {
    // Redirect back to contact form if accessed directly
    header("Location: contact.html");
    exit;
}
