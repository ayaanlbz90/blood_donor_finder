<?php
// Email sending with PHPMailer. Used for the thank-you email and the blood request alert.
// Settings are in mail_config.php. PHPMailer must be in the "phpmailer" folder (see phpmailer/README.txt).

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Safe defaults, used if mail_config.php is missing
$mail_enabled = false;
$mail_host = "smtp.gmail.com";
$mail_port = 465;
$mail_secure = "ssl";
$mail_username = "ayaanlbz90@gmail.com";
$mail_password = "ksotmhpnzdmgpldd";
$mail_from_email = "ayaanlbz90@gmail.com";
$mail_from_name = "Blood Donor Finder";
$mail_error = "";
$mail_count = 0;

if (file_exists(__DIR__ . "/../mail_config.php")) {
    include __DIR__ . "/../mail_config.php";
}

// Load PHPMailer if the files are there
$phpmailer_folder = __DIR__ . "/../phpmailer/src/";
$phpmailer_ready = file_exists($phpmailer_folder . "PHPMailer.php")
                && file_exists($phpmailer_folder . "SMTP.php")
                && file_exists($phpmailer_folder . "Exception.php");
if ($phpmailer_ready) {
    require_once $phpmailer_folder . "Exception.php";
    require_once $phpmailer_folder . "PHPMailer.php";
    require_once $phpmailer_folder . "SMTP.php";
}

// Remove line breaks from text that goes into email headers
function mail_clean($text) {
    return trim(str_replace(array("\r", "\n", "\0"), " ", (string)$text));
}

// Send one email to one or more addresses. Returns true or false.
// On failure the reason is in $mail_error.
function send_mail($recipients, $subject, $body) {
    global $mail_enabled, $phpmailer_ready, $mail_host, $mail_port, $mail_secure;
    global $mail_username, $mail_password, $mail_from_email, $mail_from_name, $mail_error, $mail_count;

    $mail_error = "";
    $mail_count = 0;

    if (!$mail_enabled) {
        $mail_error = "email is switched off in mail_config.php";
        return false;
    }
    if (!$phpmailer_ready) {
        $mail_error = "PHPMailer is not installed (see phpmailer/README.txt)";
        return false;
    }

    $to = array();
    foreach ((array)$recipients as $r) {
        $r = mail_clean($r);
        if (filter_var($r, FILTER_VALIDATE_EMAIL)) $to[] = $r;
    }
    $to = array_values(array_unique($to)); // the same address only once
    if (!$to) {
        $mail_error = "no valid email address";
        return false;
    }

    // Make a new PHPMailer. true = it throws an Exception when something goes wrong, so we can catch it below.
    $mail = new PHPMailer(true);
    try {
        // Connect to the mail server (Gmail) using the settings from mail_config.php.
        $mail->isSMTP();
        $mail->Host = $mail_host;
        $mail->Port = (int)$mail_port;
        $mail->CharSet = "UTF-8";

        // Choose the kind of secure connection.
        if ($mail_secure == "ssl") {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;      // port 465
        } elseif ($mail_secure == "tls") {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   // port 587
        } else {
            $mail->SMTPSecure = "";
            $mail->SMTPAutoTLS = false;
        }

        // Log in with the username and app password.
        if ($mail_username != "") {
            $mail->SMTPAuth = true;
            $mail->Username = $mail_username;
            $mail->Password = $mail_password;
        }

        // Who the email comes from.
        $from = mail_clean($mail_from_email);
        $mail->setFrom($from, mail_clean($mail_from_name));

        // One donor: send to that donor.
        // Many donors: send to ourselves and hide the donors with BCC, so they cannot see each other.
        if (count($to) == 1) {
            $mail->addAddress($to[0]);
        } else {
            $mail->addAddress($from);
            foreach ($to as $r) {
                $mail->addBCC($r);
            }
        }

        // Plain text email: set the subject and message, then send it.
        $mail->isHTML(false);
        $mail->Subject = mail_clean($subject);
        $mail->Body = $body;
        $mail->send();

        $mail_count = count($to);
        return true;
    } catch (Exception $ex) {
        // If sending fails, keep the reason (shown on the page). The website itself keeps working.
        $mail_error = mb_strimwidth(mail_clean($mail->ErrorInfo), 0, 150, "...", "UTF-8");
        return false;
    }
}

// Short text for the web page, telling what happened
function mail_status($ok) {
    global $mail_error, $mail_count;
    if ($ok) {
        return "Email sent to " . $mail_count . " address(es).";
    }
    return "Email could not be sent: " . rtrim($mail_error, ".") . ".";
}
