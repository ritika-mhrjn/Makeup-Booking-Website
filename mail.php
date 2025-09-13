<?php
use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
session_start();

if(isset($_POST['submit'])){
    $email=$_POST['email'];
    $htmlContent = "Thank you for subscribing to our newsletter";

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "ritika2021mhrjn@gmail.com";
        $mail->Password = "elzlcugjvwpdqacc";
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;

        $mail->setFrom("ritika2021mhrjn@gmail.com");
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = "News Letter";
        $mail->Body = $htmlContent;
        if ($mail->send()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error occurred: " . $mail->ErrorInfo;
        }

}
    ?>