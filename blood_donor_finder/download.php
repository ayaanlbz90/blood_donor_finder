<?php
// Page with the PDF download buttons. Each button links to pdf.php.
$title = "Downloads";
include "includes/header.php";
?>
<div class="wrap">
    <h2>PDF Downloads</h2>
    <div class="cards">
        <div class="card">
            <h3>Donor List</h3>
            <p>Name, blood group, city and mobile number of registered donors.</p>
            <a class="btn" href="pdf.php?type=donors">Download PDF</a>
        </div>
        <div class="card">
            <h3>Blood Request List</h3>
            <p>Details of people who want a donor.</p><br>
            <a class="btn" href="pdf.php?type=requests">Download PDF</a>
        </div>
        <div class="card">
            <h3>Donor Guide</h3>
            <p>Eligibility rules and care tips for blood donors.</p>
            <a class="btn" href="pdf.php?type=guide">Download PDF</a>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>
