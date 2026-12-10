BLOOD DONOR FINDER
Basic internship project in PHP and MySQL
By Ayaan Shaikh, BCA 3rd Year

HOW TO RUN (XAMPP)
1. Install XAMPP and start Apache and MySQL.
2. Copy the folder "blood_donor_finder" into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin , click Import, choose database.sql and click Go.
4. Open http://localhost/blood_donor_finder/

If your MySQL has a password, change it in config.php.
Import database.sql only once, or the sample rows will be added again.

PAGES
index.php         Home page with welcome and articles
become_donor.php  Donor registration form
want_donor.php    Blood request form with matching donors
download.php      PDF downloads
pdf.php           Creates the PDF files

NOTE
This is a demo for learning. It has no login, so anyone who opens it can see
the donor and request details. Use only dummy data and do not host it publicly.
The sample records are not real people.


EMAIL FEATURE (added)
1. A thank-you email is sent when someone registers as a donor.
2. When someone asks for a donor, one alert email is sent to the matching donors who gave an email address.
3. Donors do not see each other's email addresses (BCC is used).
Emails are sent with PHPMailer. Nothing is saved in a text file.

SETUP
1. Add PHPMailer: follow phpmailer/README.txt (download it and copy its "src" folder).
2. Open mail_config.php and look for the comments that say ">>> CHANGE THIS".
   Fill in your Gmail address and a Gmail APP PASSWORD
   (Google Account > Security > 2-Step Verification > App passwords), then set $mail_enabled = true.
3. Do not upload mail_config.php to GitHub (it is in .gitignore). Upload mail_config.example.php instead. It has no real password.

IF YOU ALREADY IMPORTED THE OLD DATABASE
Run update_database.sql once in phpMyAdmin (SQL tab). It adds the email column.
If you are starting fresh, import database.sql only.
Old donors have no email, so they get no alerts until you add one (see the comment in update_database.sql).

PORT
config.php uses MySQL port 2007. Change $db_port if your MySQL uses another port.
