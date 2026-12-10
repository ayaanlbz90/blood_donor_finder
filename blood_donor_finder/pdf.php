<?php
// PDF PAGE: makes the PDF files that the Downloads page and the forms link to.
//
// simple_pdf.php has our small PDF writer (send_pdf).
require "includes/simple_pdf.php";

// The link says what to make: type = donor, request, donors, requests or guide.
// id = the record number, used for a single donor slip or request slip.
$type = (isset($_GET["type"]) && is_string($_GET["type"])) ? $_GET["type"] : "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// The guide does not need the database
if ($type == "guide") {
    send_pdf("donor_guide.pdf", "Blood Donor Guide", array(
        "WHO CAN DONATE",
        "- Age 18 to 65 years (first-time donors up to 60)",
        "- Weight at least 45 kg",
        "- Haemoglobin at least 12.5 g/dL",
        "- Gap between donations: 90 days (men), 120 days (women)",
        "- Healthy on the day of donation",
        "",
        "BEFORE DONATION",
        "- Sleep well, eat a light meal and drink water",
        "",
        "AFTER DONATION",
        "- Rest for a few minutes and take refreshment",
        "- Drink plenty of fluids",
        "- Avoid heavy exercise for the rest of the day",
        "",
        "The blood centre doctor makes the final decision on eligibility."
    ));
}

require "config.php";

// Fetch rows, either all of them or one by ID
function get_rows($conn, $table, $id) {
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
    } else {
        $stmt = $conn->prepare("SELECT * FROM $table ORDER BY id");
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    return $rows;
}

// Cut or pad text so that table columns stay straight
function col($text, $width) {
    return str_pad(mb_strimwidth((string)$text, 0, $width - 1, ".", "UTF-8"), $width);
}

if ($type == "donor" && $id > 0) {
    // One donor slip: get the donor from the database and make the PDF.
    $rows = get_rows($conn, "donors", $id);
    if ($rows) {
        $d = $rows[0];
        send_pdf("donor_slip_$id.pdf", "Donor Registration Slip", array(
            "Donor ID      : " . $d["id"],
            "Name          : " . $d["name"],
            "Age           : " . $d["age"],
            "Gender        : " . $d["gender"],
            "Blood Group   : " . $d["blood_group"],
            "Weight (kg)   : " . $d["weight"],
            "Mobile        : " . $d["phone"],
            "City          : " . $d["city"],
            "Last Donation : " . ($d["last_donation"] ? $d["last_donation"] : "Not given"),
            "",
            "Thank you for registering as a blood donor."
        ));
    }
} elseif ($type == "request" && $id > 0) {
    // One request slip.
    $rows = get_rows($conn, "requests", $id);
    if ($rows) {
        $r = $rows[0];
        send_pdf("request_slip_$id.pdf", "Blood Request Slip", array(
            "Request ID    : " . $r["id"],
            "Patient       : " . $r["patient_name"],
            "Blood Group   : " . $r["blood_group"],
            "Units         : " . $r["units"],
            "Hospital      : " . $r["hospital"],
            "City          : " . $r["city"],
            "Contact       : " . $r["contact_name"],
            "Mobile        : " . $r["phone"],
            "Required Date : " . $r["required_date"]
        ));
    }
} elseif ($type == "donors") {
    // List of all donors, one line for each donor.
    $lines = array(col("ID", 6) . col("Name", 28) . col("Group", 7) . col("City", 18) . "Mobile", str_repeat("-", 82));
    foreach (get_rows($conn, "donors", 0) as $d) {
        $lines[] = col($d["id"], 6) . col($d["name"], 28) . col($d["blood_group"], 7) . col($d["city"], 18) . $d["phone"];
    }
    send_pdf("donor_list.pdf", "Registered Donor List", $lines);
} elseif ($type == "requests") {
    // List of all blood requests.
    $lines = array(col("ID", 6) . col("Patient", 22) . col("Group", 7) . col("Units", 7) . col("City", 14) . col("Needed", 12) . "Mobile", str_repeat("-", 80));
    foreach (get_rows($conn, "requests", 0) as $r) {
        $lines[] = col($r["id"], 6) . col($r["patient_name"], 22) . col($r["blood_group"], 7) . col($r["units"], 7) . col($r["city"], 14) . col($r["required_date"], 12) . $r["phone"];
    }
    send_pdf("request_list.pdf", "Blood Request List", $lines);
}

// If nothing above matched (wrong link or no such record), show a not found message.
http_response_code(404);
echo "Record not found. <a href=\"download.php\">Go back</a>";
