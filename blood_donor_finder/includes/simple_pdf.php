<?php
// A very small PDF writer for plain text lines (A4, Courier font). No library needed.
function pdf_clean($text) {
    $text = (string)$text;
    if (function_exists("iconv")) {
        $converted = @iconv("UTF-8", "ISO-8859-1//TRANSLIT", $text);
        if ($converted !== false) $text = $converted;
    }
    $text = str_replace(array("\r", "\n"), " ", $text);
    return str_replace(array("\\", "(", ")"), array("\\\\", "\\(", "\\)"), $text);
}

// Builds the PDF file as text. A PDF is a list of numbered objects, then a table (xref) that says where each object starts.
// $heading is the title under the red bar. $lines is an array of text lines. 45 lines fit on one page.
function build_pdf($heading, $lines) {
    $pages = array_chunk($lines, 45);
    if (!$pages) $pages = array(array("No records found."));
    $total = count($pages);

    // Object 1 = catalog, 2 = page tree, 3 and 4 = fonts, then 2 objects per page
    $objects = array();
    $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
    $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>";
    $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold /Encoding /WinAnsiEncoding >>";

    $kids = array();
    $n = 5;
    foreach ($pages as $i => $page) {
        $s  = "0.72 0.07 0.13 rg 0 780 595 62 re f\n";
        $s .= "BT /F2 18 Tf 1 1 1 rg 40 812 Td (Blood Donor Finder) Tj ET\n";
        $s .= "BT /F1 11 Tf 1 1 1 rg 40 793 Td (" . pdf_clean($heading) . ") Tj ET\n";
        $y = 750;
        foreach ($page as $line) {
            $s .= "BT /F1 10 Tf 0 0 0 rg 40 $y Td (" . pdf_clean($line) . ") Tj ET\n";
            $y -= 15;
        }
        $footer = "Generated on " . date("d-m-Y") . "   Page " . ($i + 1) . " of " . $total;
        $s .= "BT /F1 8 Tf 0.4 0.4 0.4 rg 40 30 Td (" . $footer . ") Tj ET\n";

        $objects[$n] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents " . ($n + 1) . " 0 R >>";
        $objects[$n + 1] = "<< /Length " . strlen($s) . " >>\nstream\n" . $s . "endstream";
        $kids[] = "$n 0 R";
        $n += 2;
    }
    $objects[2] = "<< /Type /Pages /Kids [" . implode(" ", $kids) . "] /Count $total >>";
    ksort($objects);

    $pdf = "%PDF-1.4\n";
    $offsets = array();
    foreach ($objects as $num => $body) {
        $offsets[] = strlen($pdf);
        $pdf .= "$num 0 obj\n$body\nendobj\n";
    }
    $xref = strlen($pdf);
    $size = count($objects) + 1;
    $pdf .= "xref\n0 $size\n0000000000 65535 f \n";
    foreach ($offsets as $offset) {
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }
    $pdf .= "trailer\n<< /Size $size /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
    return $pdf;
}

// Builds the PDF and sends it to the browser as a download.
function send_pdf($filename, $heading, $lines) {
    $pdf = build_pdf($heading, $lines);
    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Length: " . strlen($pdf));
    echo $pdf;
    exit;
}
