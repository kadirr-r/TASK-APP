<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Validate email
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        $to = $email;
        $subject = "Welcome to ICS 2.2 | Account Verification";
        $message = "
        <html>
        <head><title>Account Verification</title></head>
        <body>
            <p>Hello " . htmlspecialchars($name) . ",</p>
            <p>You requested an account on ICS 2.2.</p>
            <p>In order to use this account you need to 
            <a href='http://yourapp.com/verify.php?email=$email'>Click Here</a> 
            to complete the registration process.</p>
            <p>Regards,<br>Systems Admin<br>ICS 2.2</p>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: no-reply@yourapp.com";

        if (mail($to, $subject, $message, $headers)) {
            echo "Email sent successfully.";
        } else {
            echo "Failed to send email.";
        }
    } else {
        echo "Invalid email format.";
    }
}
?>