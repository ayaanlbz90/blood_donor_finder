<?php
// BLOOD BANK DATA (real blood banks, copied from public directories)
//
// Each line is one blood bank:
// bb(name, address, city, state, phone, source, featured)
// featured = true means it is shown on the page before anyone searches.
//
// To add a blood bank, copy one line and change the text. The state and city
// drop-down lists on blood_banks.php are made from this list automatically.
// The state and city spelling must be the same on every line, for example "Ahmedabad".
//
// Sources used:
// e-RaktKosh = Government of India blood bank directory (eraktkosh.mohfw.gov.in)
// Delhi SACS = Delhi State AIDS Control Society blood bank list (dsacs.delhi.gov.in)
// Karnataka Red Cross = redcrosskarnataka.org
// Nadiad directory = nadiad.splenden.in (a local directory, so phone numbers are missing)
//
// >>> CHANGE THIS if you like: call each number once and fix any that changed.

function bb($name, $address, $city, $state, $phone, $source, $featured = false) {
    return array("name" => $name, "address" => $address, "city" => $city, "state" => $state,
                 "phone" => $phone, "source" => $source, "featured" => $featured);
}

$blood_banks = array(
    // ----- Delhi -----
    bb("Indian Red Cross Society NHQ Blood Centre", "1, Red Cross Road, Sansad Marg Area, New Delhi 110001", "New Delhi", "Delhi", "011-23711551", "e-RaktKosh, Delhi SACS", true),
    bb("AIIMS Blood Bank (CNC)", "Ansari Nagar, Ring Road, New Delhi 110029", "New Delhi", "Delhi", "011-26588700, 011-26583625", "Delhi SACS", true),
    bb("Safdarjung Hospital Blood Bank", "Ring Road, New Delhi", "New Delhi", "Delhi", "011-26168470", "Delhi SACS"),
    bb("Rajiv Gandhi Cancer Institute Blood Bank", "Sector 5, Rohini, New Delhi 110085", "New Delhi", "Delhi", "011-27051011", "Delhi SACS"),
    bb("Holy Family Hospital Blood Bank", "Okhla Road, Jamia Nagar, New Delhi 110025", "New Delhi", "Delhi", "011-26845900", "Delhi SACS"),
    bb("Moolchand Hospital Blood Bank", "Lajpat Nagar III, New Delhi 110024", "New Delhi", "Delhi", "011-26920217", "Delhi SACS"),

    // ----- Tamil Nadu -----
    bb("Christian Medical College (CMC) Hospital, Department of Transfusion Medicine", "IDA Scudder Road, Vellore", "Vellore", "Tamil Nadu", "0416-2282641", "e-RaktKosh", true),
    bb("Government Kalaignar Centenary Super Speciality Hospital Blood Bank", "First Floor, Guindy, Chennai", "Chennai", "Tamil Nadu", "8144899740", "e-RaktKosh", true),

    // ----- Chandigarh -----
    bb("Blood Centre, Government Medical College and Hospital", "Department of Transfusion Medicine, Block D, Level II, Sector 32, Chandigarh", "Chandigarh", "Chandigarh", "0172-2502210", "e-RaktKosh", true),

    // ----- Karnataka -----
    bb("Karnataka Red Cross Blood Centre", "26, Red Cross Bhavan, Race Course Road, Bengaluru 560001", "Bengaluru", "Karnataka", "080-22268435, 080-22264205", "Karnataka Red Cross", true),
    bb("Rotary Udyog Red Cross Blood Bank", "No. 19, 2nd Main Road, Peenya 1st Stage, Phase 1, Peenya, Bengaluru 560058", "Bengaluru", "Karnataka", "080-40982008, 9663366620", "Karnataka Red Cross"),

    // ----- West Bengal -----
    bb("Blood Bank, R.G. Kar Medical College and Hospital", "1, Khudiram Bose Sarani, Kolkata 700004", "Kolkata", "West Bengal", "033-25557576", "e-RaktKosh", true),
    bb("Calcutta National Medical College and Hospital Blood Bank", "24, Gorachand Road, Kolkata 700014", "Kolkata", "West Bengal", "033-22848397", "e-RaktKosh"),

    // ----- Gujarat -----
    bb("Ahmedabad Raktdan Kendra (formerly Mahagujarat Blood Bank)", "Near Maninagar Fire Station, 21-22 Parth Empire, opp. Rambaug Police Station, Ahmedabad", "Ahmedabad", "Gujarat", "9033137939", "e-RaktKosh"),
    bb("Sardar Vallabhbhai Patel Institute of Medical Science and Research Blood Centre", "Ellisbridge, Ahmedabad", "Ahmedabad", "Gujarat", "9924480412", "e-RaktKosh", true),
    bb("Cross World Voluntary Blood Centre", "Cross World Blood Bank (Voluntary) and Sankalp Diagnostics, Ahmedabad", "Ahmedabad", "Gujarat", "9327015909", "e-RaktKosh"),
    bb("Dhiraj Blood Centre", "Dhiraj General Hospital, Waghodia Road, Vadodara", "Vadodara", "Gujarat", "9428050667", "e-RaktKosh"),
    bb("Medical Care Centre Trust (Shri Jalaram Blood Bank)", "Kashibe, Vadodara", "Vadodara", "Gujarat", "9825335065, 9979876507, 9727988988", "e-RaktKosh"),
    bb("PDU Government Hospital Blood Bank", "Hospital Chowk, Rajkot", "Rajkot", "Gujarat", "0281-2450385", "e-RaktKosh"),
    bb("Kumarpal Gandhi Blood Centre", "Omkar-1, Building 2, 1st floor, GIDC, Ankleshwar, Bharuch", "Ankleshwar", "Gujarat", "9081102102", "e-RaktKosh"),
    bb("Life Line (Blood Bank and RTPCR)", "Santram Mandir Road, near Gita Mandir, Nadiad", "Nadiad", "Gujarat", "", "Nadiad directory"),
    bb("Nadiad Raktdan Kendra", "", "Nadiad", "Gujarat", "", "Nadiad directory"),
    bb("Vishal Bharat Charitable Trust Nadiad Raktadan Kendra", "", "Nadiad", "Gujarat", "", "Nadiad directory")
);
