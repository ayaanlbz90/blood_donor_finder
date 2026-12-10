<?php
// SEARCH BY CITY PAGE
// This page does three things:
// 1. Shows a small search form (city, and an optional blood group).
// 2. Looks for matching donors in the database.
// 3. Shows the donors that were found in a table.
//
// Files used by this page:
// config.php = connects to the database ($conn)
// functions.php = list of blood groups and helper functions
require "config.php";
require "includes/functions.php";

// $searched becomes true after the form is sent. $donors holds the donors that were found.
$searched = false;
$donors = array();
$errors = array();

// The form uses GET, so the search words are in the web address (?city=Nadiad).
// Read them here. trim() removes extra spaces.
$city = (isset($_GET["city"]) && is_string($_GET["city"])) ? trim($_GET["city"]) : "";
$group = (isset($_GET["blood_group"]) && is_string($_GET["blood_group"])) ? trim($_GET["blood_group"]) : "";

// Run the search only when a search was sent (the page opened normally has no city in the address)
if (isset($_GET["city"])) {
    $searched = true;

    // CHECK THE INPUT: each problem adds a message to $errors.
    if ($city == "" || strlen($city) > 40) $errors[] = "Enter a city name (up to 40 characters).";
    if ($group != "" && !in_array($group, $blood_groups)) $errors[] = "Select a valid blood group.";

    if (!$errors) {
        // In LIKE, % and _ are special characters. Put a backslash in front of them,
        // then add % on both sides, so "nad" also finds "Nadiad".
        $safe = str_replace(array("\\", "%", "_"), array("\\\\", "\\%", "\\_"), $city);
        $like = "%" . $safe . "%";

        // Prepared statement: the ? marks are filled in below (protects against SQL injection).
        if ($group == "") {
            // Search by city only
            $stmt = $conn->prepare("SELECT name, blood_group, city, phone FROM donors WHERE city LIKE ? ORDER BY city, name");
            $stmt->bind_param("s", $like);
        } else {
            // Search by city and blood group
            $stmt = $conn->prepare("SELECT name, blood_group, city, phone FROM donors WHERE city LIKE ? AND blood_group = ? ORDER BY city, name");
            $stmt->bind_param("ss", $like, $group);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Put each donor that was found into the $donors list.
        while ($row = $result->fetch_assoc()) {
            $donors[] = $row;
        }
    }
}

// $title is shown in the browser tab. header.php draws the top of the page (logo and menu).
$title = "Search by City";
include "includes/header.php";
?>
<div class="wrap">
    <h2>Search Donors by City</h2>

    <form method="get" action="search.php">
        <label>City</label>
        <input type="text" name="city" maxlength="40" required value="<?php echo e($city); ?>">

        <label>Blood Group (optional)</label>
        <select name="blood_group">
            <option value="">-- Any group --</option>
            <?php foreach ($blood_groups as $g) { ?>
                <option <?php if ($group == $g) echo "selected"; ?>><?php echo $g; ?></option>
            <?php } ?>
        </select>

        <button type="submit" class="btn">Search</button>
    </form>

    <?php if ($errors) { ?>
        <div class="error"><?php foreach ($errors as $error) echo e($error) . "<br>"; ?></div>
    <?php } ?>

    <?php if ($searched && !$errors) { ?>
        <h3><?php echo count($donors); ?> donor(s) found in "<?php echo e($city); ?>"<?php if ($group != "") echo " with blood group " . e($group); ?></h3>

        <?php if ($donors) { ?>
            <div class="table-box">
                <table>
                    <tr><th>Name</th><th>Group</th><th>City</th><th>Mobile</th></tr>
                    <?php foreach ($donors as $d) { ?>
                        <tr>
                            <td><?php echo e($d["name"]); ?></td>
                            <td><?php echo e($d["blood_group"]); ?></td>
                            <td><?php echo e($d["city"]); ?></td>
                            <td><?php echo e($d["phone"]); ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <p class="note">Confirm that the donor is eligible today. Blood must be tested and cross-matched at a blood centre.</p>
        <?php } else { ?>
            <p>No donor found. Try another city or a shorter spelling, or <a href="want_donor.php">make a blood request</a>.</p>
        <?php } ?>
    <?php } ?>
</div>
<?php include "includes/footer.php"; ?>