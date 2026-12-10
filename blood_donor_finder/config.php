<?php
// Database settings
// DATABASE CONNECTION: every page that needs the database loads this file.
//
// localhost = MySQL runs on this same computer.
$db_host = "localhost";
// XAMPP's default MySQL user is root.
$db_user = "root";
// XAMPP's default MySQL password is empty.
$db_pass = "";
// The database created by database.sql.
$db_name = "blood_donor_finder";
// >>> CHANGE THIS if your MySQL uses another port (the standard MySQL port is 3306).
$db_port = 2007;

// Do not show PHP's own database errors. We show our own message below.
mysqli_report(MYSQLI_REPORT_OFF);
// Connect to MySQL. $conn is used by the pages to run queries.
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

// Stop with a message if the connection failed.
if ($conn->connect_error) {
    die("Database connection failed. Start MySQL and import database.sql first.");
}
// Use UTF-8 so all letters are saved correctly.
$conn->set_charset("utf8mb4");
