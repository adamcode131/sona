<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['nom'] ; 
    $dateD = $_POST['dateD'] ; 
    $dateA = $_POST['dateA'] ; 
    $np = $_POST['nombre_personnes'] ; 
    $nc = $_POST['nombres_chambres'] ; 
    $phone = $_POST['phone'] ; 

    $mail = new PHPMailer(true);

    try {
        $mail->SMTPSecure = 'ssl';
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'adammrizeq131@gmail.com';                     //SMTP username
        $mail->Password   = 'pycf roxl hazk yobv'   ; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('adammrizeq131@gmail.com', 'Mailer');
        $mail->addAddress('adammrizeq131@gmail.com', 'ADAM MRIZEQ');     //Add a recipient



        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Nouvelle Reservation';
        $mail->Body    = "
        
            <h2>Booking Request</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Check-in:</strong> $dateD</p>
            <p><strong>Check-out:</strong> $dateA</p>
            <p><strong>Guests:</strong> $np</p>        
        ";
        // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
        
    }



?>
