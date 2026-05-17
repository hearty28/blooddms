<?php
// Function to authenticate the user by email and password
function authenticateUser($pdo, $email, $password) {
    // Prepare the SQL query to fetch user data based on the email
    $sql = "SELECT * FROM tb_donors WHERE Email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    
    // Execute the query
    $stmt->execute();

    // Fetch the user data
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Check if the password matches (password is stored plain, no hashing in this case)
        if ($user['Password'] == $password) {
            // If the password matches, return the user data
            return $user;
        } else {
            // If the password does not match, return false
            return false;
        }
    } else {
        // If no user is found with that email, return false
        return false;
    }
}

// Function to authenticate admin by admin_username and password
function authenticateAdmin($pdo, $email, $password) {
    // Use admin_email instead of admin_username for lookup
    $sql = "SELECT * FROM admin WHERE Admin_Email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);

    $stmt->execute();

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        // Plain text password check (not recommended, but matches your case)
        if ($admin['Password'] == $password) {
            return $admin;
        } else {
            return false;
        }
    } else {
        return false;
    }


    
}function authenticateHospital($pdo, $email, $password) {
    $query = "SELECT * FROM tb_hospital WHERE Hospital_Email = :email LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $hospital = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($hospital && $hospital['Hospital_Password'] === $password) {
        return $hospital;
    }

    return false;
}


?>
