<?php
// Include the database connection
include('../database/database.php');  // Ensure this is correct

// Function to insert the user into the database
function insertUser($pdo, $Name, $Email, $Password, $Phone, $Address, $Blood_Group, $Date_Of_Birth) {
    // Prepare the SQL query to insert the user data into the tb_donors table
    $sql = "INSERT INTO tb_donors (Name, Email, Password, Phone, Address, Blood_Group, Date_Of_Birth)
            VALUES (:Name, :Email, :Password, :Phone, :Address, :Blood_Group, :Date_Of_Birth)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':Name', $Name);
    $stmt->bindParam(':Email', $Email);
    $stmt->bindParam(':Password', $Password); // No hashing here
    $stmt->bindParam(':Phone', $Phone);
    $stmt->bindParam(':Address', $Address);
    $stmt->bindParam(':Blood_Group', $Blood_Group);
    $stmt->bindParam(':Date_Of_Birth', $Date_Of_Birth);

    // Execute the query
    return $stmt->execute();
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $Name = $_POST['name'];
    $Email = $_POST['email'];
    $Password = $_POST['password']; // No password hashing
    $Phone = $_POST['phone'];
    $Address = $_POST['address'];
    $Blood_Group = $_POST['blood_group'];
    $Date_Of_Birth = $_POST['date_of_birth'];

    // Validate that the required fields are not empty
    if (empty($Name) || empty($Email) || empty($Password) || empty($Phone) || empty($Address) || empty($Blood_Group) || empty($Date_Of_Birth)) {
        // Redirect with an error message if validation fails
        header('Location: ../register_form.php?error=Please fill in all fields.');
        exit();
    }

    try {
        // Insert user data into the tb_donors table
        if (insertUser($pdo, $Name, $Email, $Password, $Phone, $Address, $Blood_Group, $Date_Of_Birth)) {
            // Redirect to login page after successful registration
            header('Location: ../index.php');
            exit();
        } else {
            // If insertion fails, redirect back with an error
            header('Location: ../register_form.php?error=Something went wrong. Please try again.');
            exit();
        }
    } catch (PDOException $e) {
        // If there’s a database error, redirect with the error message
        header('Location: ../register_form.php?error=' . $e->getMessage());
        exit();
    }
} else {
    // If the request method is not POST, redirect to the registration form
    header('Location: ../register_form.php');
    exit();
}
