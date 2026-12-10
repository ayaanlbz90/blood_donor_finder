<?php
// HELPER FILE: lists and small functions that many pages use.
//
// The 8 blood groups. They fill the drop-down lists and are used to check the input.
$blood_groups = array("A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-");

// Red cell compatibility: patient group => donor groups that can give
$compatible = array(
    "A+"  => array("A+", "A-", "O+", "O-"),
    "A-"  => array("A-", "O-"),
    "B+"  => array("B+", "B-", "O+", "O-"),
    "B-"  => array("B-", "O-"),
    "AB+" => array("A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"),
    "AB-" => array("A-", "B-", "AB-", "O-"),
    "O+"  => array("O+", "O-"),
    "O-"  => array("O-")
);

// Escape text before showing it in HTML
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// Read a trimmed value from a submitted form
function post($key) {
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : "";
}

// Checks that the text is a real date written as YYYY-MM-DD, for example 2026-12-31.
function valid_date($date) {
    $d = DateTime::createFromFormat("Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}
