<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

if (isset($_POST['message']) && isset($_POST['email'])) {
    
    $alertMessage = $_POST['message'];
    $receivingUserEmail = $_POST['email']; 

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = $_ENV['Host'];                       
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = $_ENV['Username']; 
        $mail->Password   = $_ENV['Passkey'];     
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
        $mail->Port       = $_ENV['Port'];                                    

        $mail->setFrom($_ENV['Username'], 'Security System');
        
        $mail->addAddress($receivingUserEmail);       

        // Content
        $mail->isHTML(false);                                       
        $mail->Subject = 'Your Secure OTP Verification Code! Lions International';
        $mail->Body    = $alertMessage; 

        $mail->send();
        echo "Success: OTP mailed to " . $receivingUserEmail;
        
    } catch (Exception $e) {
        echo "Error: Code could not be mailed. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Error: Missing data fields.";
}
?>