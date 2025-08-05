<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Here you would typically process the form data, such as saving it to a database
    // For demonstration, we'll just echo the values
    echo "Activity Title: " . htmlspecialchars($title) . "<br>";
    echo "Activity Description: " . htmlspecialchars($description) . "<br>";
    echo "Activity Status: " . htmlspecialchars($status) . "<br>";
    // Process the form data (e.g., save to database)
}