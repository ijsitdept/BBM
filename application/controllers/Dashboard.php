<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');

        $this->load->model(['Bbm_model', 'Area_model']);
    }

    public function index()
    {
        $data['menu'] = 'dashboard';

        $user_area = $this->session->userdata('area_id');

        // ================= FILTER =================
        $start   = $this->input->get('start') ?: date('Y-m-01');
        $end     = $this->input->get('end')   ?: date('Y-m-d');
        $area_id = $this->input->get('area_id') ?: $user_area;

        // ================= CHART DATA (VEHICLE CODE) =================
        $chart = $this->Bbm_model
            ->chart_by_vehicle_code($start, $end, $area_id);

        // Pastikan numerik (Chart.js aman)
        $chart_data = [];
        foreach ($chart as $c) {
            $chart_data[] = [
                'vehicle_code' => $c->vehicle_code,
                'total_rp'     => (float)$c->total_rp,
                'total_liter'  => (float)$c->total_liter
            ];
        }

        $data['chart_data'] = $chart_data;

        // ================= AREA DROPDOWN =================
        $data['areas'] = ($this->session->userdata('role') === 'admin')
            ? $this->Area_model->get_all()
            : $this->Area_model->get_by_id($user_area);

        $data['start'] = $start;
        $data['end']   = $end;
        $data['area_id'] = $area_id;

        $data['chart_data'] = $chart_data;

        $data['bbm_pie']   = $this->Bbm_model
            ->get_pie_bbm($start, $end, $area_id);

        $data['bbm_table'] = $this->Bbm_model
            ->get_table_bbm($start, $end, $area_id);

        $data['bbm_table_detail'] = $this->Bbm_model
            ->get_table_bbm_detail($start, $end, $area_id);



        $this->load->view('dashboard/index', $data);
    }

    public function export_bbm_excel()
    {
        $this->load->model('Bbm_model');

        $start   = $this->input->get('start');
        $end     = $this->input->get('end');
        $area_id = $this->input->get('area_id');

        $data = $this->Bbm_model->get_table_bbm_detail($start, $end, $area_id);

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=bbm_detail.xls");

        echo "Tanggal\tPlat\tKendaraan\tDriver\tJenis BBM\tKM Awal\tKM Akhir\tKM Total\tLiter\tRupiah\tUser\tArea\n";

foreach ($data as $r) {
    echo date('d-m-Y', strtotime($r->created_at)) . "\t";
    echo "{$r->vehicle_code}\t";
    echo "{$r->vehicle_name}\t";
    echo "{$r->driver_name}\t";
    echo "{$r->bbm_type_name}\t";
    echo "{$r->km_awal}\t";
    echo "{$r->km_akhir}\t";
    echo "{$r->km_total}\t";
    echo "{$r->bbm_liter}\t";
    echo "{$r->bbm_rp}\t";
    echo "{$r->user_name}\t";
    echo "{$r->area_name}\n";
}

    }
}
