<?php
// BECOME A DONOR PAGE
// This page does three things:
// 1. Shows the donor registration form.
// 2. When the form is sent, checks every field.
// 3. If everything is correct, saves the donor in the database and sends a thank-you email.
//
// Files used by this page:
// config.php = connects to the database ($conn)
// functions.php = list of blood groups and small helper functions
// mail.php = sends emails
require "config.php";
require "includes/functions.php";
require "includes/mail.php";

// $errors collects the error messages to show.
// $new_id will hold the donor ID after saving.
// $mail_note holds the text about the email (sent or not sent).
$errors = array();
$new_id = 0;
$mail_note = "";

// This part runs only when the form is submitted.
// (Opening the page normally is GET. Pressing the button sends POST.)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Take each value from the form.
    // post() removes extra spaces. (int) changes text into a number.
    $name = post("name");
    $age = (int)post("age");
    $gender = post("gender");
    $group = post("blood_group");
    $weight = (int)post("weight");
    $phone = post("phone");
    $email = post("email");
    $city = post("city");
    $last = post("last_donation");

    // CHECK THE INPUT: each problem adds a message to $errors.
    if ($name == "" || strlen($name) > 60) $errors[] = "Enter your name (up to 60 characters).";
    if ($age < 18 || $age > 65) $errors[] = "Age must be between 18 and 65.";
    if (!in_array($gender, array("Male", "Female", "Other"))) $errors[] = "Select your gender.";
    if (!in_array($group, $blood_groups)) $errors[] = "Select your blood group.";
    if ($weight < 45 || $weight > 200) $errors[] = "Weight must be between 45 and 200 kg.";
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = "Enter a valid 10-digit mobile number.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 80) $errors[] = "Enter a valid email address.";
    if ($city == "" || strlen($city) > 40) $errors[] = "Enter your city (up to 40 characters).";
    if ($last != "" && (!valid_date($last) || $last > date("Y-m-d"))) $errors[] = "Last donation date cannot be in the future.";
    if (!isset($_POST["agree"])) $errors[] = "Please tick the consent box.";

    // No problems found, so save the donor.
    if (!$errors) {
        // If the last donation date is empty, save NULL (nothing).
        $last_value = $last == "" ? null : $last;
        // Save with a prepared statement. The ? marks are filled in below, so what the user types
        // can never change the SQL command. This protects against SQL injection.
        $stmt = $conn->prepare("INSERT INTO donors (name, age, gender, blood_group, weight, phone, email, city, last_donation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        // Fill the ? marks in the same order. Letters: s = text, i = number (one letter for each ?).
        $stmt->bind_param("sississss", $name, $age, $gender, $group, $weight, $phone, $email, $city, $last_value);
        // execute() runs the command. It gives true if the donor was saved.
        if ($stmt->execute()) {
            // insert_id is the ID that MySQL gave to the new donor.
            $new_id = $conn->insert_id;

            // Thank-you email. If it fails, the registration is still saved.
            $text  = "Hello " . mail_clean($name) . ",\n\n";
            $text .= "Thank you for registering as a blood donor.\n\n";
            $text .= "Donor ID: " . $new_id . "\n";
            $text .= "Blood group: " . $group . "\n";
            $text .= "City: " . mail_clean($city) . "\n\n";
            $text .= "Please remember:\n";
            $text .= "- You can donate at age 18 to 65, with weight of at least 45 kg and haemoglobin of at least 12.5 g/dL\n";
            $text .= "- The gap between donations is 90 days for men and 120 days for women\n";
            $text .= "- Donate only when you are healthy\n\n";
            $text .= "If someone needs your blood group, you may get an email with the hospital and a contact number.\n\n";
            $text .= "If you did not register, please ignore this email.\n\n";
            $text .= "Blood Donor Finder\n";
            $mail_note = mail_status(send_mail($email, "Thank you for registering as a blood donor", $text));

            // Empty the form values, so the form is blank after saving.
            $_POST = array();
        } else {
            $errors[] = "Could not save your details. Please try again.";
        }
    }
}

// $title is shown in the browser tab. header.php draws the top of the page (logo and menu).
$title = "Become Donor";
include "includes/header.php";
?>
<div class="wrap narrow">
    <h2>Become a Donor</h2>

    <?php if ($new_id) { ?>
        <div class="success">
            Thank you! You are registered. Your donor ID is <strong><?php echo $new_id; ?></strong>.<br>
            <a class="btn" href="pdf.php?type=donor&amp;id=<?php echo $new_id; ?>">Download Donor Slip (PDF)</a>
            <?php if ($mail_note) { ?><p class="note"><?php echo e($mail_note); ?></p><?php } ?>
        </div>
    <?php } ?>

    <?php if ($errors) { ?>
        <div class="error"><?php foreach ($errors as $error) echo e($error) . "<br>"; ?></div>
    <?php } ?>

    <form method="post">
        <label>Full Name</label>
        <input type="text" name="name" maxlength="60" required value="<?php echo e(post("name")); ?>">

        <label>Age</label>
        <input type="number" name="age" min="18" max="65" required value="<?php echo e(post("age")); ?>">

        <label>Gender</label>
        <select name="gender" required>
            <option value="">-- Select --</option>
            <?php foreach (array("Male", "Female", "Other") as $g) { ?>
                <option <?php if (post("gender") == $g) echo "selected"; ?>><?php echo $g; ?></option>
            <?php } ?>
        </select>

        <label>Blood Group</label>
        <select name="blood_group" required>
            <option value="">-- Select --</option>
            <?php foreach ($blood_groups as $g) { ?>
                <option <?php if (post("blood_group") == $g) echo "selected"; ?>><?php echo $g; ?></option>
            <?php } ?>
        </select>

        <label>Weight (kg)</label>
        <input type="number" name="weight" min="45" max="200" required value="<?php echo e(post("weight")); ?>">

        <label>Mobile Number</label>
        <input type="tel" name="phone" pattern="[6-9][0-9]{9}" maxlength="10" required value="<?php echo e(post("phone")); ?>">

        <label>Email</label>
        <input type="email" name="email" maxlength="80" required value="<?php echo e(post("email")); ?>" required>

        <label>City</label>
        <input type="text" name="city" maxlength="40" required value="<?php echo e(post("city")); ?>">

        <label>Last Donation Date (optional)</label>
        <input type="date" name="last_donation" max="<?php echo date("Y-m-d"); ?>" value="<?php echo e(post("last_donation")); ?>">

        <label class="check"><input type="checkbox" name="agree" required> I agree that my details may be shown to people who need blood and that I may get email alerts.</label>

        <button type="submit" class="btn">Register as Donor</button>
    </form>
</div>
<?php include "includes/footer.php"; ?>
