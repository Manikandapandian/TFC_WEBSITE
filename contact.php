<?php
// Database connection
$servername = "localhost";
$username   = "root";  // default in XAMPP
$password   = "";      // default in XAMPP
$dbname     = "contact_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($email) && !empty($message)) { 
        $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

        if ($conn->query($sql) === TRUE) {
            echo "✅ Message sent successfully!";
        } else {
            echo "❌ Database Error: " . $conn->error;
        }
    } else {
        echo "⚠️ Please fill all fields.";
    }
}

$conn->close();
?>

<style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .response-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        .response-box h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #fff;
            background: #007BFF;
            padding: 10px 15px;
            border-radius: 6px;
        }
        a:hover {
            background: #0056b3;
        }
    </style>
