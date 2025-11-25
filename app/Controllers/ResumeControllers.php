<?php
session_start();
$_SESSION['resume_data'] = $_POST;


namespace App\Controllers;

use App\Models\Resume;
use Dompdf\Dompdf;

class ResumeController
{
    // Load form page
    public function showForm()
    {
        include __DIR__ . '/../Views/form.php';
    }

    // Load Preview Page
    public function preview()
    {
        // Pass POST data to preview page
        $resume = new Resume($_POST);

        // Make $resume available inside preview.php
        $data = $resume->data; 

        include __DIR__ . '/../Views/preview.php';
    }

    // Generate and download PDF
    public function downloadPdf()
    {
        $resume = new Resume($_POST);
        $data = $resume->data;

        // Load the resume template into a buffer
        ob_start();
        include __DIR__ . '/../Views/resume_template.php';
        $html = ob_get_clean();

        // Initialize DOMPDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        // A4 Sheet — Portrait Mode
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF
        $dompdf->render();

        // Download PDF
        $dompdf->stream('Resume.pdf', [
            'Attachment' => 1  // 1 = force download
        ]);
    }
}
