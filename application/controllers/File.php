<?php
class File extends CI_Controller
{
    public function nota_bbm($bbm_id)
    {
        $row = $this->db
            ->select('nota_bbm')
            ->where('bbm_id', $bbm_id)
            ->get('bbm_usage')
            ->row();

        if (!$row || empty($row->nota_bbm)) {
            show_404();
        }

        $this->output
            ->set_content_type($this->detectMime($row->nota_bbm))
            ->set_output($row->nota_bbm);
    }

    public function nota_penginapan($bbm_id)
    {
        $row = $this->db
            ->select('nota_penginapan')
            ->where('bbm_id', $bbm_id)
            ->get('bbm_usage')
            ->row();

        if (!$row || empty($row->nota_penginapan)) {
            show_404();
        }

        $this->output
            ->set_content_type($this->detectMime($row->nota_penginapan))
            ->set_output($row->nota_penginapan);
    }

    private function detectMime($binary)
    {
        if (substr($binary, 0, 4) === "%PDF") {
            return 'application/pdf';
        }
        return 'image/jpeg'; // fallback aman
    }
}
