<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class Dompdf_gen
{
    public $dompdf;

    public function __construct()
    {
        // LOAD AUTOLOAD COMPOSER (INI KUNCI)
        require_once FCPATH . 'vendor/autoload.php';

        $options = new Options();
        $options->set('isRemoteEnabled', true); // WAJIB agar gambar tampil
        $options->set('defaultFont', 'DejaVu Sans');

        $this->dompdf = new Dompdf($options);
    }

    public function load_view($html, $filename = 'document', $paper = 'A4', $orientation = 'portrait')
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper($paper, $orientation);
        $this->dompdf->render();
        $this->dompdf->stream($filename . '.pdf', ['Attachment' => false]);
    }
}
