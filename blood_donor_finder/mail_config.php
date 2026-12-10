<?php
// ===== EMAIL SETTINGS (used with PHPMailer) =====
// Keep this file private. It is listed in .gitignore.
// Never upload your real password to GitHub.

// >>> CHANGE THIS: set to true after you fill in the details below
$mail_enabled = true;

// These are the settings for a Gmail account.
// In Gmail: Google Account > Security > turn on 2-Step Verification > App passwords,
// create an app password and paste it below (16 letters, no spaces).
$mail_host = "smtp.gmail.com";
$mail_port = 465;
$mail_secure = "ssl";          // "ssl" for port 465, "tls" for port 587, "none" for no encryption

// >>> CHANGE THIS: your Gmail address
$mail_username = "ayaanlbz90@gmail.com";

// >>> CHANGE THIS: your Gmail APP PASSWORD (not your normal Gmail password)
$mail_password = "ksotmhpnzdmgpldd";

// >>> CHANGE THIS: the address emails come from (use the same Gmail address)
$mail_from_email = "ayaanlbz90@gmail.com";

// >>> CHANGE THIS if you like: the sender name people see
$mail_from_name = "Blood Donor Finder";
