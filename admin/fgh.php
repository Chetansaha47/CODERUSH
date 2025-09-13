<?php require_once("CODERUSH/tc-lib-pdf-main/src/Tcpdf.php");

// Fetch website content
$websiteContent = file_get_contents('https://google.com');

// Create new PDF document
$pdf = new TCPDF();

// Add a page
$pdf->AddPage();

// Write HTML content
$pdf->writeHTML($websiteContent);

// Output PDF
$pdf->Output('google.pdf', 'I');

?>