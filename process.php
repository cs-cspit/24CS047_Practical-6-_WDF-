<?php
// Function to sanitize user input
function sanitizeInput($data) {
    // Remove leading/trailing whitespace
    $data = trim($data);
    // Remove backslashes
    $data = stripslashes($data);
    // Convert special characters to HTML entities to prevent XSS
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Check if the form was submitted using POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs
    $name = sanitizeInput($_POST["name"]);
    $email = sanitizeInput($_POST["email"]);
    $password = sanitizeInput($_POST["password"]); // Note: Passwords should be hashed in a real-world scenario

    // Basic server-side validation
    if (!empty($name) && !empty($email) && !empty($password)) {
        // Corrected: Hash the password before storing it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Define the file path
        $file_path = "registrations.txt";

        // Open the file in append mode ('a')
        $file = fopen($file_path, "a");

        // Prepare the data to be written
        // Note: Storing plain passwords is a security risk. Hashing is a much better practice.
        // For this example, we'll write the hashed password.
        $data_to_write = "Name: $name | Email: $email | Password: $hashed_password\n";

        // Write the data to the file and close it
        fwrite($file, $data_to_write);
        fclose($file);

        // Display a success message to the user
        echo "<div class='response-container'><h3 class='success-message'>Registration Successful! 🎉</h3>";
        echo "<p>Thank you, <strong>$name</strong>. Your details have been stored.</p>";
        echo "<a href='index.html'>Go Back to Registration Form</a></div>";
    } else {
        // Display an error message if any field is empty
        echo "<div class='response-container'><h3 class='error-message'>Error: Please fill all fields! 😞</h3>";
        echo "<a href='index.html'>Try Again</a></div>";
    }
} else {
    // Display a message for invalid request methods
    echo "<div class='response-container'><h3 class='error-message'>Invalid Request Method. Please submit the form.</h3>";
    echo "<a href='index.html'>Back to Form</a></div>";
}
?>