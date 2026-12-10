<?php
// TOP OF EVERY PAGE: logo and menu.
//
// $current is the file name of the page that is open, for example index.php.
// It is used to highlight the active menu link.
$current = basename($_SERVER["PHP_SELF"]);
// The menu: file name => text shown on the link.
$menu = array(
    "index.php" => "Home",
    "become_donor.php" => "Become Donor",
    "want_donor.php" => "Want Donor",
    "search.php" => "Search by City",
    "blood_banks.php" => "Blood Banks",
    "download.php" => "Downloads"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . " - " : ""; ?>Blood Donor Finder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="wrap">
        <a class="logo" href="index.php"><span class="drop"></span>Blood Donor Finder</a>
        <nav>
        <?php foreach ($menu as $file => $label) { ?>
            <a href="<?php echo $file; ?>" class="<?php echo $current == $file ? "active" : ""; ?>"><?php echo $label; ?></a>
        <?php } ?>
        </nav>
    </div>
</header>
<main>
