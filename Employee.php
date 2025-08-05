<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = htmlspecialchars($_POST['email']);
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $role = htmlspecialchars($_POST['role']);

    // Here you would typically process the form data, such as saving it to a database
    // For demonstration, we'll just echo the values
    echo "Employee Email: " . $email . "<br>";
    echo "Employee Name: " . $name . "<br>";
    echo "Employee Phone: " . $phone . "<br>";
    echo "Employee Role: " . $role . "<br>";
    // Process the form data (e.g., save to database)
}