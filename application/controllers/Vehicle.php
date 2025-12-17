<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('logged_in')) redirect('auth');
        if($this->session->userdata('role') != 'admin') show_error('Access denied',403);

        $this->load->model(['Vehicle_model', 'Area_model']);
    }

    public function image($side, $vehicle_id)
{
    // MATIKAN SEMUA OUTPUT
    ob_clean();

    $map = [
        'front' => 'photo_front',
        'back'  => 'photo_back',
        'left'  => 'photo_left',
        'right' => 'photo_right'
    ];

    if (!isset($map[$side])) {
        show_404();
    }

    $column = $map[$side];

    $row = $this->db
        ->select($column)
        ->where('vehicle_id', $vehicle_id)
        ->get('vehicles')
        ->row();

    if (!$row || empty($row->$column)) {
        show_404();
    }

    // SQLSRV bisa return STREAM
    $binary = $row->$column;

    if (is_resource($binary)) {
        $binary = stream_get_contents($binary);
    }

    // HEADER WAJIB
    header("Content-Type: image/jpeg");
    header("Content-Length: " . strlen($binary));
    header("Cache-Control: no-cache");

    echo $binary;
    exit;
}


    public function list()
    {
        $data['menu'] = 'vehicles';
        $data['vehicles'] = $this->Vehicle_model->get_all();
        $this->load->view('vehicle/list', $data);
    }

    public function add()
{
    $data['menu']  = 'vehicles';
    $data['areas'] = $this->Area_model->get_all();

    if ($this->input->post()) {

        $insert = [
            'vehicle_code' => $this->input->post('vehicle_code'),
            'vehicle_name' => $this->input->post('vehicle_name'),
            'area_id'      => $this->input->post('area_id'),

            // FOTO KENDARAAN (IMAGE)
            'photo_front'  => $this->_get_image_binary('photo_front'),
            'photo_back'   => $this->_get_image_binary('photo_back'),
            'photo_left'   => $this->_get_image_binary('photo_left'),
            'photo_right'  => $this->_get_image_binary('photo_right'),
        ];

        $this->Vehicle_model->insert($insert);
        redirect('vehicle/list');
    }

    $this->load->view('vehicle/add', $data);
}


    public function edit($id)
{
    $data['menu']    = 'vehicles';
    $data['vehicle'] = $this->Vehicle_model->get_by_id($id);
    $data['areas']   = $this->Area_model->get_all();

    if ($this->input->post()) {

        $update = [
            'vehicle_code' => $this->input->post('vehicle_code'),
            'vehicle_name' => $this->input->post('vehicle_name'),
            'area_id'      => $this->input->post('area_id'),
        ];

        // FOTO DEPAN
        if (!empty($_FILES['photo_front']['tmp_name'])) {
            $update['photo_front'] = $this->_get_image_binary('photo_front');
        }

        // FOTO BELAKANG
        if (!empty($_FILES['photo_back']['tmp_name'])) {
            $update['photo_back'] = $this->_get_image_binary('photo_back');
        }

        // FOTO KIRI
        if (!empty($_FILES['photo_left']['tmp_name'])) {
            $update['photo_left'] = $this->_get_image_binary('photo_left');
        }

        // FOTO KANAN
        if (!empty($_FILES['photo_right']['tmp_name'])) {
            $update['photo_right'] = $this->_get_image_binary('photo_right');
        }

        $this->Vehicle_model->update($id, $update);
        redirect('vehicle/list');
    }

    $this->load->view('vehicle/edit', $data);
}

private function _get_image_binary($field)
{
    if (!empty($_FILES[$field]['tmp_name'])) {
        return file_get_contents($_FILES[$field]['tmp_name']);
    }
    return null;
}


}
