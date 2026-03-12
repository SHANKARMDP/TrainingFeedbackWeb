<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "training_db";

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$student_name = $_POST['student_name'];
$training_program = $_POST['training_program'];
$trainer_name = $_POST['trainer_name'];
$training_rating = $_POST['training_rating'];
$trainer_knowledge = $_POST['trainer_knowledge'];
$material_quality = $_POST['material_quality'];
$suggestions = $_POST['suggestions'];

// Insert query
$sql = "INSERT INTO feedback 
(student_name, training_program, trainer_name, training_rating, trainer_knowledge, material_quality, suggestions) 
VALUES 
('$student_name', '$training_program', '$trainer_name', '$training_rating', '$trainer_knowledge', '$material_quality', '$suggestions')";

if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>