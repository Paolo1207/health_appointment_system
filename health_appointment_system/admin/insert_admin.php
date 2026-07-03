<?php
// Include the database connection
include '../config/db.php';

// Define admin data to be inserted
$username = 'nikkacaldito';
$first_name = 'nikka';
$middle_name = 'Delica';
$last_name = 'Caldito';
$email = 'nikkacadito6@gmail.com';
$contact_number = '09385319012';
$password = password_hash('nikkacaldito', PASSWORD_BCRYPT); // Hash the password for security

// Prepare the SQL query to insert data into the admins table
$sql = "INSERT INTO admins (username, first_name, middle_name, last_name, email, contact_number, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

// Prepare the statement
$stmt = $conn->prepare($sql);

// Bind the parameters to the query
$stmt->bind_param("sssssss", $username, $first_name, $middle_name, $last_name, $email, $contact_number, $password);

// Execute the query
if ($stmt->execute()) {
    echo "New admin inserted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

// Close the statement and database connection
$stmt->close();
$conn->close();
?>
