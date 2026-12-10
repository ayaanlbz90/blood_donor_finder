<?php
// WANT A DONOR PAGE
// This page does four things:
// 1. Shows the blood request form.
// 2. When the form is sent, checks every field.
// 3. Saves the request and finds donors whose blood group is compatible.
// 4. Sends one alert email to those donors and shows them on the page.
//
// Files used by this page:
// config.php = connects to the database ($conn)
// functions.php = blood groups, compatibility list and helper functions
// mail.php = sends emails
require "config.php";
require "includes/functions.php";
require "includes/mail.php";

// $errors collects the error messages to show.
// $new_id will hold the request ID after saving.
// $matches will hold the donors that were found.
// $mail_note holds the text about the alert email.
$errors = array();
$new_id = 0;
$matches = array();
$mail_note = "";

// This part runs only when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Take each value from the form (post() removes extra spaces, (int) makes a number).
    $patient = post("patient_name");
    $group = post("blood_group");
    $units = (int)post("units");
    $hospital = post("hospital");
    $city = post("city");
    $contact = post("contact_name");
    $phone = post("phone");
    $date = post("required_date");

    // CHECK THE INPUT: each problem adds a message to $errors.
    if ($patient == "" || strlen($patient) > 60) $errors[] = "Enter the patient name.";
    if (!in_array($group, $blood_groups)) $errors[] = "Select the blood group.";
    if ($units < 1 || $units > 10) $errors[] = "Units must be between 1 and 10.";
    if ($hospital == "" || strlen($hospital) > 80) $errors[] = "Enter the hospital name.";
    if ($city == "" || strlen($city) > 40) $errors[] = "Enter the city.";
    if ($contact == "" || strlen($contact) > 60) $errors[] = "Enter the contact person's name.";
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = "Enter a valid 10-digit mobile number.";
    if (!valid_date($date) || $date < date("Y-m-d")) $errors[] = "Required date cannot be in the past.";

    // No problems found, so save the request.
    if (!$errors) {
        // Prepared statement: the ? marks are filled in below (protects against SQL injection).
        $stmt = $conn->prepare("INSERT INTO requests (patient_name, blood_group, units, hospital, city, contact_name, phone, required_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        // s = text, i = number, one letter for each ? in the same order.
        $stmt->bind_param("ssisssss", $patient, $group, $units, $hospital, $city, $contact, $phone, $date);

        if ($stmt->execute()) {
            // insert_id is the ID that MySQL gave to the new request.
            $new_id = $conn->insert_id;

            // Find donors with a compatible group; same city is listed first.
            // The group list comes from our own array, so it is safe to place in the query.
            $list = "'" . implode("','", $compatible[$group]) . "'";
            // $compatible comes from functions.php. It tells which donor groups can give to the patient's group.
            // ORDER BY (city = ?) DESC puts donors from the patient's city first, then the rest by name.
            $find = $conn->prepare("SELECT name, blood_group, city, phone, email FROM donors WHERE blood_group IN ($list) ORDER BY (city = ?) DESC, name");
            $find->bind_param("s", $city);
            $find->execute();
            $result = $find->get_result();
            // Put each donor that was found into the $matches list.
            while ($row = $result->fetch_assoc()) {
                $matches[] = $row;
            }

            // Send ONE alert email to the matching donors who gave an email address.
            // Donors do not see each other's addresses.
            $emails = array();
            // Collect the email address of every matching donor (donors without an email are skipped).
            foreach ($matches as $m) {
                if (!empty($m["email"])) $emails[] = $m["email"];
            }
            // >>> CHANGE THIS (optional): the most donors to email for one request
            $emails = array_slice($emails, 0, 20);

            // If there is at least one address, write the email text and send it.
            if ($emails) {
                $text  = "Hello,\n\n";
                $text .= "A patient needs blood. You are receiving this because you are registered as a donor with a compatible blood group.\n\n";
                $text .= "Blood group needed: " . $group . "\n";
                $text .= "Units: " . $units . "\n";
                $text .= "Hospital: " . mail_clean($hospital) . ", " . mail_clean($city) . "\n";
                $text .= "Needed by: " . $date . "\n";
                $text .= "Contact: " . mail_clean($contact) . " (" . $phone . ")\n\n";
                $text .= "Please donate only if you are healthy and eligible today. The blood centre will test and check the blood.\n\n";
                $text .= "Blood Donor Finder\n";
                $mail_note = "Alert: " . mail_status(send_mail($emails, "Blood needed: " . $group . " in " . $city, $text));
            }
        } else {
            $errors[] = "Could not save the request. Please try again.";
        }
    }
}

// $title is shown in the browser tab. header.php draws the top of the page (logo and menu).
$title = "Want Donor";
include "includes/header.php";
?>
<div class="wrap narrow">
    <h2>Want a Donor</h2>

    <?php if ($new_id) { ?>
        <div class="success">
            Your request is saved. Request ID: <strong><?php echo $new_id; ?></strong><br>
            <a class="btn" href="pdf.php?type=request&amp;id=<?php echo $new_id; ?>">Download Request Slip (PDF)</a>
            <?php if ($mail_note) { ?><p class="note"><?php echo e($mail_note); ?></p><?php } ?>
        </div>

        <h3>Matching Donors for <?php echo e($group); ?></h3>
        <?php if ($matches) { ?>
            <div class="table-box">
                <table>
                    <tr><th>Name</th><th>Group</th><th>City</th><th>Mobile</th></tr>
                    <?php foreach ($matches as $m) { ?>
                        <tr>
                            <td><?php echo e($m["name"]); ?></td>
                            <td><?php echo e($m["blood_group"]); ?></td>
                            <td><?php echo e($m["city"]); ?></td>
                            <td><?php echo e($m["phone"]); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <p class="note">Confirm that the donor is eligible today. Blood must be tested and cross-matched at a blood centre.</p>
        <?php } else { ?>
            <p>No matching donor is registered yet. Please contact your nearest blood centre.</p>
        <?php } ?>
        <p><a href="want_donor.php">Make another request</a></p>

    <?php } else { ?>

        <?php if ($errors) { ?>
            <div class="error"><?php foreach ($errors as $error) echo e($error) . "<br>"; ?></div>
        <?php } ?>

        <form method="post">
            <label>Patient Name</label>
            <input type="text" name="patient_name" maxlength="60" required value="<?php echo e(post("patient_name")); ?>">

            <label>Blood Group Needed</label>
            <select name="blood_group" required>
                <option value="">-- Select --</option>
                <?php foreach ($blood_groups as $g) { ?>
                    <option <?php if (post("blood_group") == $g) echo "selected"; ?>><?php echo $g; ?></option>
                <?php } ?>
            </select>

            <label>Units Needed</label>
            <input type="number" name="units" min="1" max="10" required value="<?php echo e(post("units")); ?>">

            <label>Hospital Name</label>
            <input type="text" name="hospital" maxlength="80" required value="<?php echo e(post("hospital")); ?>">

            <label>City</label>
            <input type="text" name="city" maxlength="40" required value="<?php echo e(post("city")); ?>">

            <label>Contact Person</label>
            <input type="text" name="contact_name" maxlength="60" required value="<?php echo e(post("contact_name")); ?>">

            <label>Mobile Number</label>
            <input type="tel" name="phone" pattern="[6-9][0-9]{9}" maxlength="10" required value="<?php echo e(post("phone")); ?>">

            <label>Required Date</label>
            <input type="date" name="required_date" min="<?php echo date("Y-m-d"); ?>" required value="<?php echo e(post("required_date")); ?>">

            <button type="submit" class="btn">Find Donor</button>
        </form>
    <?php } ?>
</div>
<?php include "includes/footer.php"; ?>
