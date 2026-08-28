<?php

namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;

class EmailHelper
{
    public static function sendMail($to, $subject, $template, $data = [], $replyTo = null)
    {
        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = env('MAIL_PORT');

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addAddress($to);

            if ($replyTo) {
                $mail->addReplyTo($replyTo['email'], $replyTo['name']);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = view($template, $data)->render();

            return $mail->send();

        } catch (Exception $e) {
            Log::error('Email Error: ' . $e->getMessage());
            return false;
        }
    }
}