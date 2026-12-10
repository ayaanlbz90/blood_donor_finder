PHPMailer goes in this folder.

Option 1 (no Composer, easiest)
1. Open https://github.com/PHPMailer/PHPMailer and click Releases, then download the latest "Source code (zip)".
2. Unzip it. Inside you will find a folder named "src".
3. Copy that "src" folder into THIS folder, so these files exist:
      phpmailer/src/PHPMailer.php
      phpmailer/src/SMTP.php
      phpmailer/src/Exception.php
4. Also copy the file LICENSE from the zip into this folder (PHPMailer is free software under the LGPL licence).

Option 2 (with Composer)
Run this in the project folder:  composer require phpmailer/phpmailer
Then change the three "require_once" lines in includes/mail.php to:
      require_once __DIR__ . "/../vendor/autoload.php";

Until PHPMailer is added, the website works normally but shows "PHPMailer is not installed" instead of sending email.
