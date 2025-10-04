<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // make sure you installed PHPMailer via Composer

function sendOTP($reciever, $code) {
  $mail = new PHPMailer(true);
  try {
      // Server settings
      $mail->isSMTP();
      $mail->Host       = 'smtp.gmail.com'; // or your SMTP server
      $mail->SMTPAuth   = true;
      $mail->Username   = 'lipz.coder@gmail.com'; // your email
      $mail->Password   = 'yhxx odup xwcq fsaf';   // Gmail App Password (not normal password)
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
      $mail->Port       = 587;

      // Recipients
      $mail->setFrom('lipz.coder@gmail.com', 'Admin App');
      $mail->addAddress($reciever);
      // $mail->addCC('hengphilippe@hotmail.com');

      // Content
      $mail->isHTML(true);
      $mail->Subject = 'Confirmation Code';
      $mail->Body    = "<b>Hello!</b><br>This is your code : $code <br>";

      if ($mail->send()) 
        return true;
      return false;
      
  } catch (Exception $e) {
      echo "Message could not be sent. Error: {$mail->ErrorInfo}";
  }
}

