<?php
function send_join_request_email($toEmail, $userName, $userSkills, $userEmail, $projectName)
{
    $subject = 'Someone wants to join your project';
    $body = "Hello,\n\nUser $userName wants to join your project.\n\nSkills: $userSkills\nEmail: $userEmail\n\nProject: $projectName\n";

    $useMail = false; // Set true after configuring SMTP or PHPMailer

    if ($useMail) {
        $headers = "From: noreply@collabconnect.local";
        return mail($toEmail, $subject, $body, $headers);
    }

    $logFile = __DIR__ . '/../logs/email.log';
    $logLine = '[' . date('Y-m-d H:i:s') . "] To: $toEmail | $subject\n$body\n----\n";
    file_put_contents($logFile, $logLine, FILE_APPEND);

    return true;
}
