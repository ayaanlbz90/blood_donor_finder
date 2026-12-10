<?php
// BLOOD BANKS PAGE
// This page does three things:
// 1. Shows two drop-down lists: first the state, then the city.
// 2. After the button is clicked, shows the real blood banks of that city.
// 3. Before any search, shows well-known blood banks from across India.
//
// Files used by this page:
// functions.php = the e() helper that makes text safe to show
// blood_banks_data.php = the list of blood banks (no database needed)
require "includes/functions.php";
require "includes/blood_banks_data.php";

// Make a list of states and the cities in each state, from the blood bank list.
// Example: $places["Gujarat"] = array("Ahmedabad", "Nadiad", ...)
$places = array();
foreach ($blood_banks as $b) {
    $places[$b["state"]][$b["city"]] = $b["city"];
}
ksort($places);
foreach ($places as $name => $cities) {
    sort($cities);
    $places[$name] = $cities;
}

// The form uses GET, so the choice is in the web address (?state=Gujarat&city=Nadiad).
$state = (isset($_GET["state"]) && is_string($_GET["state"])) ? trim($_GET["state"]) : "";
$city = (isset($_GET["city"]) && is_string($_GET["city"])) ? trim($_GET["city"]) : "";

$searched = isset($_GET["state"]) || isset($_GET["city"]);
$errors = array();
$found = array();

if ($searched) {
    // The state must be in our list, and the city must belong to that state.
    if (!isset($places[$state]) || !in_array($city, $places[$state], true)) {
        $errors[] = "Please select a state and then a city from the lists.";
    } else {
        foreach ($blood_banks as $b) {
            if ($b["state"] == $state && $b["city"] == $city) $found[] = $b;
        }
    }
}

// Before any search (or after a wrong choice), show the well-known blood banks.
$featured = array();
foreach ($blood_banks as $b) {
    if ($b["featured"]) $featured[] = $b;
}

// Shows one blood bank as a card. Empty details are shown as "Not listed".
function show_bank($b) {
    echo '<div class="card">';
    echo '<h3>' . e($b["name"]) . '</h3>';
    echo '<p><strong>Address:</strong> ' . ($b["address"] != "" ? e($b["address"]) : "Not listed") . '</p>';
    echo '<p><strong>Phone:</strong> ' . ($b["phone"] != "" ? e($b["phone"]) : "Not listed") . '</p>';
    echo '<p class="note">' . e($b["city"]) . ', ' . e($b["state"]) . ' &middot; Source: ' . e($b["source"]) . '</p>';
    echo '</div>';
}

// $title is shown in the browser tab. header.php draws the top of the page (logo and menu).
$title = "Blood Banks";
include "includes/header.php";
?>
<div class="wrap">
    <h2>Find Blood Banks</h2>

    <form method="get" action="blood_banks.php">
        <label>State</label>
        <select name="state" id="state" required>
            <option value="">-- Select state --</option>
            <?php foreach ($places as $name => $cities) { ?>
                <option <?php if ($state == $name) echo "selected"; ?>><?php echo e($name); ?></option>
            <?php } ?>
        </select>

        <label>City</label>
        <select name="city" id="city" required>
            <option value="">-- Select city --</option>
        </select>

        <button type="submit" class="btn">Show Blood Banks</button>
    </form>

    <?php if ($errors) { ?>
        <div class="error"><?php foreach ($errors as $error) echo e($error) . "<br>"; ?></div>
    <?php } ?>

    <?php if ($searched && !$errors) { ?>
        <h3><?php echo count($found); ?> blood bank(s) in <?php echo e($city); ?>, <?php echo e($state); ?></h3>
        <div class="cards">
            <?php foreach ($found as $b) show_bank($b); ?>
        </div>
    <?php } else { ?>
        <h3>Well-known blood banks across India</h3>
        <p class="note">Large government and Red Cross blood banks from different states. This is a list of known centres, not a ranking.</p>
        <div class="cards">
            <?php foreach ($featured as $b) show_bank($b); ?>
        </div>
    <?php } ?>

    <p class="banner">Your city not listed? Search every registered blood bank in India on the official
        <a href="https://eraktkosh.mohfw.gov.in/BLDAHIMS/bloodbank/nearbyBBRed.cnt" target="_blank" rel="noopener">e-RaktKosh</a> portal.</p>
    <p class="note">Details are copied from public directories and can change. Please call the blood bank before you go. In an emergency, go to the nearest hospital.</p>
</div>

<script>
// When a state is chosen, fill the city list with the cities of that state.
var places = <?php echo json_encode($places, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var chosenCity = <?php echo json_encode($city, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
var stateBox = document.getElementById("state");
var cityBox = document.getElementById("city");

function fillCities() {
    cityBox.length = 1;                          // keep only "-- Select city --"
    var list = places[stateBox.value] || [];
    for (var i = 0; i < list.length; i++) {
        var option = new Option(list[i], list[i]);
        if (list[i] == chosenCity) option.selected = true;
        cityBox.add(option);
    }
}

stateBox.onchange = function () { chosenCity = ""; fillCities(); };
fillCities();
</script>
<?php include "includes/footer.php"; ?>
