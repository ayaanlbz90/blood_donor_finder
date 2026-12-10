<?php include "includes/header.php"; ?>
<section class="hero">
    <div class="wrap">
        <h1>Welcome to Blood Donor Finder</h1>
        <p>Donate blood, save lives. Register as a donor or find a donor when you need one.</p>
        <a class="btn light" href="become_donor.php">Become a Donor</a>
        <a class="btn outline" href="want_donor.php">I Want a Donor</a>
    </div>
</section>
<div class="wrap">
    <h2>Articles about Blood Donation</h2>
    <div class="cards articles">
        <article class="card">
            <h3>Why Donate Blood?</h3>
            <p>Blood cannot be made in a factory. Patients in accidents, surgery, childbirth and
            treatment for thalassaemia or cancer depend on people who donate it. One donation can be
            separated into red cells, plasma and platelets, so it can help more than one patient.</p>
        </article>
        <article class="card">
            <h3>Who Can Donate?</h3>
            <ul>
                <li>Age 18 to 65 years (first-time donors up to 60)</li>
                <li>Weight at least 45 kg</li>
                <li>Haemoglobin at least 12.5 g/dL</li>
                <li>Gap between donations: 90 days (men), 120 days (women)</li>
                <li>Healthy on the day of donation</li>
            </ul>
            <p class="note">The blood centre doctor makes the final decision.</p>
        </article>
        <article class="card">
            <h3>Before and After Donation</h3>
            <p><strong>Before:</strong> sleep well, eat a light meal and drink water.</p>
            <p><strong>After:</strong> rest for a few minutes, take the refreshment offered, drink
            plenty of fluids and avoid heavy exercise for the rest of the day.</p>
        </article>
        <article class="card">
            <h3>Myths and Facts</h3>
            <p><strong>Myth:</strong> Donating blood makes you weak for months.<br>
            <strong>Fact:</strong> The body replaces the fluid quickly and rebuilds red cells over some weeks.</p>
            <p><strong>Myth:</strong> You can catch a disease by donating.<br>
            <strong>Fact:</strong> A new sterile needle is used for every donor.</p>
        </article>
    </div>

    <h2>Blood Group Compatibility (Red Cells)</h2>
    <div class="table-box">
        <table>
            <tr><th>Patient group</th><th>Can receive from</th></tr>
            <?php
            // Load the compatibility list, then print one table row for each blood group.
            include_once "includes/functions.php";
            foreach ($compatible as $group => $from) {
                echo "<tr><td><strong>" . $group . "</strong></td><td>" . implode(", ", $from) . "</td></tr>";
            }
            ?>
        </table>
    </div>

    <p class="banner">World Blood Donor Day: 14 June &middot; National Voluntary Blood Donation Day (India): 1 October</p>
</div>

<?php include "includes/footer.php"; ?>
