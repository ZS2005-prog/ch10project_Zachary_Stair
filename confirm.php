<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
     <h1>Building a Dynamic Form with PHP</h1>
    <p>Zachary Stair</p>
    <p>November 10, 2025</p> 
    <?php 
    // This block checks if the form is submitted and uses the $_POST array to store the information in PHP variables. it also trims the inputs and for $email the filter_var sanitizes the users input for security reason.
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $name = trim($_POST["name"]);
     $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
     $message = trim($_POST["message"]);
    }
    // This block pulls up an error message if any of the fileds are not valid.
    $error = ''; 
    if (empty($name) || empty($email) || empty($message)) {
        $error = '<p class="error">Every field must be filled out.</p>';
    }
    // This block shows a success message if the inputs in the form are valid.
    $success_message = ""; 
    $success_class = ""; 
    if (empty($error_message)) {
        $success_message = "Thank you very much, " . $name . "! The message you sent has been received."; 
        $success_class = "success";
    }
    // This block should display the appropirate message inside a styled div that uses an echo that should also display the inputs.
    echo '<div class="' . $message_class . '">' . $message_text . '</div>';
    if ($message_class == 'success') {
        echo '<p>Name: ' . $name . '</p>';
        echo '<p>Email: ' . $email . '</p>'; 
        echo '<p>Message: ' . $message . '</p>';
    }
    ?>
</body>
</html>
