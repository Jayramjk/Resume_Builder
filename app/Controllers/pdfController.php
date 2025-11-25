<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

session_start();

if (isset($_POST['download_pdf'])) {

    // Load saved resume data
    if (!isset($_SESSION['resume_data'])) {
        die("No resume data found.");
    }

    $resume = $_SESSION['resume_data'];
    $data = $resume; // Make it available to template

    // Create filename
    $first = isset($resume['first_name']) ? $resume['first_name'] : "My";
    $last  = isset($resume['last_name'])  ? $resume['last_name'] : "Resume";

    // Replace spaces & unwanted chars
    $safe_first = preg_replace('/[^A-Za-z0-9]/', '', $first);
    $safe_last  = preg_replace('/[^A-Za-z0-9]/', '', $last);

    $filename = $safe_first . "_" . $safe_last . "_Resume.pdf";

    // Capture HTML
    ob_start();
    include '../Views/preview_pdf_template.php'; // must exist
    $html = ob_get_clean();

    // Dompdf setup
    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Output PDF with custom filename
    $dompdf->stream($filename, ["Attachment" => 1]);
    exit;
}

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultPaperSize', 'A4');
$options->set('defaultMediaType', 'print');

$dompdf = new Dompdf($options);

// remove margins
$dompdf->setPaper('A4', 'portrait');
$dompdf->set_option('isPhpEnabled', true);
$dompdf->set_option('isHtml5ParserEnabled', true);
$dompdf->set_option('dpi', 120);
$dompdf->set_option('defaultPaperMargins', 0);

// ------------------------------------------------------------
// 1. Load your CSS file
// ------------------------------------------------------------
$cssFile = __DIR__ . "/../../public/css/preview_style.css";  // adjust path
$css = file_get_contents($cssFile);

// ------------------------------------------------------------
// 2. Load your HTML template
// ------------------------------------------------------------
ob_start();
include "preview_pdf_template.php";  // your HTML resume file
$htmlContent = ob_get_clean();

// ------------------------------------------------------------
// 3. Combine CSS + HTML
// ------------------------------------------------------------
$dompdf->loadHtml("
    <style>$css</style>
    $htmlContent
");

// ------------------------------------------------------------
$dompdf->render();
$dompdf->stream("resume.pdf");

