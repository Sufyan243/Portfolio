<?php
//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

header('Content-Type: application/json');

try {
    // Get form data and sanitize
    $name = filter_var($_POST['your-name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['your-email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['your-message'], FILTER_SANITIZE_STRING);

    if(empty($name) || empty($email) || empty($message)) {
        throw new Exception('All fields are required');
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    //Enable debug output
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    ob_start(); // Start output buffering

    //Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'syedmuhammadsufyan237@gmail.com';
    $mail->Password   = 'ujay noya omlc jjfs';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    //Recipients
    $mail->setFrom('syedmuhammadsufyan237@gmail.com', 'Contact Form');
    $mail->addAddress('syedmuhammadsufyan237@gmail.com', 'Syed Muhammad Sufyan');
    $mail->addReplyTo($email, $name);

    //Content
    $mail->isHTML(true);
    $mail->Subject = "New Contact Form Message from $name";
    $mail->Body    = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { padding: 20px; }
                .header { background: #f6b846; padding: 10px; color: white; }
                .content { padding: 20px 0; }
                .footer { color: #666; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New Contact Form Message</h2>
                </div>
                <div class='content'>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Message:</strong></p>
                    <p>$message</p>
                </div>
                <div class='footer'>
                    <p>This message was sent from your portfolio contact form.</p>
                </div>
            </div>
        </body>
        </html>
    ";
    $mail->AltBody = "From: $name\nEmail: $email\nMessage: $message";

    $mail->send();
    $debug = ob_get_clean(); // Get debug output
    
    // Log debug info to file
    error_log("Email Debug Info: " . $debug, 3, "email_debug.log");
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you! Your message has been sent.'
    ]);

} catch (Exception $e) {
    $debug = ob_get_clean(); // Get debug output
    error_log("Email Error: " . $mail->ErrorInfo . "\nDebug: " . $debug, 3, "email_error.log");
    
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => "Message could not be sent. Error: " . $e->getMessage(),
        'debug' => $debug
    ]);
}
?>
