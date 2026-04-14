<?php

// Sample data
$users = [
    "1" => ["name" => "Zyrus", "email" => "Zyrus@gmail.com"],
    "2" => ["name" => "Dexter", "email" => "dexter@gmail.com"],
    "3" => ["name" => "Charlie", "email" => "charlie@gmail.com"]
];

// Get ID safely
$id = $_GET['id'] ?? "";

// Validate input
if ($id === "") {
    echo "⚠ No User ID received.";
    exit;
}

// Check if user exists
if (isset($users[$id])) {
    echo "<b>User Found:</b><br>";
    echo "<b>Name:</b> " . htmlspecialchars($users[$id]['name']) . "<br>";
    echo "<b>Email:</b> " . htmlspecialchars($users[$id]['email']);
} else {
    echo "❌ User not found.";
}