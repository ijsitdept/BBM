<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bbm extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Pastikan user sudah login
        if (!$this->session->userdata('logged_in')) redirect('auth');

        // Load model
        $this->load->model([
            'Driver_model',
            'Vehicle_model',
            'Bbm_model',
            'Area_model',
            'Bbm_type_model'
        ]);
    }

    /* ================= FORM TAMBAH ================= */
    public function tambah()
    {
        $role      = $this->session->userdata('role');
        $user_area = $this->session->userdata('area_id');

        // ===== SET AREA =====
        if ($role === 'admin') {
            $data['areas'] = $this->Area_model->get_all();
            $data['selected_area'] = $this->input->get('area_id') ?: $user_area;
        } else {
            $data['areas'] = null;
            $data['selected_area'] = $user_area;

            $area = $this->Area_model->get_by_id($user_area);
            $data['selected_area_name'] = $area ? $area->area_name : '';
        }



        // ===== GET DRIVERS & VEHICLES BERDASARKAN AREA =====
        $data['drivers']   = $this->Driver_model->get_by_area($data['selected_area']);
        $data['vehicles']  = $this->Vehicle_model->get_by_area($data['selected_area']);
        $data['bbm_types'] = $this->Bbm_type_model->get_all();

        $data['bbm'] = null; // form tambah, tidak ada data
        $data['menu'] = 'bbm_form';
        $this->load->view('bbm/form', $data);
    }

    /* ================= FORM EDIT ================= */
    public function edit($bbm_id)
    {
        if (!$bbm_id) show_404();

        $role      = $this->session->userdata('role');
        $user_area = $this->session->userdata('area_id');

        // ===== SET AREA =====
        if ($role === 'admin') {
            $data['areas'] = $this->Area_model->get_all();
            $data['selected_area'] = $this->input->get('area_id') ?: $user_area;
        } else {
            $data['areas'] = null;
            $data['selected_area'] = $user_area;

            $area = $this->Area_model->get_by_id($user_area);
            $data['selected_area_name'] = $area ? $area->area_name : '';
        }



        // ===== GET DRIVERS & VEHICLES BERDASARKAN AREA =====
        $data['drivers']   = $this->Driver_model->get_by_area($data['selected_area']);
        $data['vehicles']  = $this->Vehicle_model->get_by_area($data['selected_area']);
        $data['bbm_types'] = $this->Bbm_type_model->get_all();

        // ===== AMBIL DATA BBM =====
        $data['bbm'] = $this->Bbm_model->get_by_id($bbm_id);
        if (!$data['bbm']) show_404();

        $data['menu']   = 'bbm_form';
        $data['action'] = 'edit'; // untuk view mengetahui ini edit
        $this->load->view('bbm/form', $data); // pakai form.php yang sama dengan tambah
    }

    /* ================= PREVIEW FILE DARI DATABASE ================= */
    public function file($type, $id)
    {
        $row = $this->db
            ->select($type)
            ->where('bbm_id', $id)
            ->get('bbm_usage')
            ->row();

        if (!$row || empty($row->$type)) {
            show_404();
        }

        $binary = $row->$type;

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->buffer($binary);

        header("Content-Type: $mime");
        header("Content-Length: " . strlen($binary));
        echo $binary;
        exit; // 🚨 WAJIB
    }



    /* ================= SAVE (INSERT / UPDATE) ================= */
    public function save()
    {
        $bbm_id = $this->input->post('bbm_id');

        $data = [
            'user_id'      => $this->session->userdata('user_id'),
            'area_id'      => $this->input->post('area_id'),
            'driver_id'    => $this->input->post('driver_id'),
            'vehicle_id'   => $this->input->post('vehicle_id'),
            'vehicle_code' => $this->input->post('vehicle_code'),
            'rute'         => $this->input->post('rute'),
            'bbm_type_id'  => $this->input->post('bbm_type_id'),
            'bbm_rp'       => $this->input->post('bbm_rp'),
            'bbm_liter'    => $this->input->post('bbm_liter'),
            'km_awal'      => $this->input->post('km_awal'),
            'km_akhir'     => $this->input->post('km_akhir')
        ];

        if (!empty($_FILES['nota_bbm']['tmp_name'])) {
            $data['nota_bbm'] = fopen($_FILES['nota_bbm']['tmp_name'], 'rb');
        }
        if (!empty($_FILES['nota_penginapan']['tmp_name'])) {
            $data['nota_penginapan'] = fopen($_FILES['nota_penginapan']['tmp_name'], 'rb');
        }

        try {
            if (!empty($bbm_id)) {
                $this->Bbm_model->update($bbm_id, $data);
            } else {
                $this->Bbm_model->insert($data);
            }
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('bbm/' . (!empty($bbm_id) ? 'edit/' . $bbm_id : 'tambah'));
        }

        redirect('bbm/list');
    }

    /* ================= DELETE ================= */
    public function delete($id)
    {
        if (!$id) show_404();

        $this->Bbm_model->delete($id);
        redirect('bbm/list');
    }

    /* ================= AJAX GET DRIVERS & VEHICLES ================= */
    public function get_drivers_vehicles()
    {
        $area_id = $this->input->get('area_id');

        $drivers = $this->Driver_model->get_by_area($area_id);
        $vehicles = $this->Vehicle_model->get_by_area($area_id);

        echo json_encode([
            'drivers'  => $drivers,
            'vehicles' => $vehicles
        ]);
    }

    /* ================= LIST ================= */
    public function list()
    {
        $role      = $this->session->userdata('role');
        $user_area = $this->session->userdata('area_id');

        $start = $this->input->get('start') ?: date('Y-m-01');
        $end   = $this->input->get('end')   ?: date('Y-m-d');

        if ($role === 'admin') {
            $area_id       = $this->input->get('area_id') ?: $user_area;
            $data['areas'] = $this->Area_model->get_all();
        } else {
            $area_id       = $user_area; // 🔒 USER TERKUNCI AREA
            $data['areas'] = null;
        }

        $data['bbm'] = $this->Bbm_model->get_all([
            'area_id' => $area_id,
            'start'   => $start,
            'end'     => $end
        ]);

        $data['start']   = $start;
        $data['end']     = $end;
        $data['area_id'] = $area_id;
        $data['menu']    = 'bbm_list';

        $this->load->view('bbm/list', $data);
    }


    public function export_pdf()
    {
        $this->load->library('dompdf_gen');

        $start   = $this->input->get('start');
        $end     = $this->input->get('end');
        $area_id = $this->input->get('area_id');

        $data['bbm']   = $this->Bbm_model->get_filtered_bbm($start, $end, $area_id);
        $data['start'] = $start;
        $data['end']   = $end;

        // Render view ke HTML
        $html = $this->load->view('bbm/export_pdf', $data, true);

        // DOMPDF
        $dompdf = $this->dompdf_gen->dompdf;
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape'); // lebih aman utk tabel
        $dompdf->render();

        $dompdf->stream(
            "EXPORT_BBM_" . date('Ymd_His') . ".pdf",
            ['Attachment' => false]
        );
    }
}
