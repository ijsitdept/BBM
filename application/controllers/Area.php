<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Area extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('logged_in')) redirect('auth');
        if($this->session->userdata('role') != 'admin') show_error('Access denied',403);

        $this->load->model('Area_model');
    }

    public function list()
    {
        $data['menu'] = 'areas';
        $data['areas'] = $this->Area_model->get_all();
        $this->load->view('area/list', $data);
    }

    public function add()
    {
        $data['menu'] = 'areas';

        if($this->input->post()){
            $this->Area_model->insert([
                'area_name'=>$this->input->post('area_name')
            ]);
            redirect('area/list');
        }

        $this->load->view('area/add', $data);
    }

    public function edit($id)
    {
        $data['menu'] = 'areas';
        $data['area'] = $this->Area_model->get_by_id($id);

        if($this->input->post()){
            $this->Area_model->update($id, [
                'area_name'=>$this->input->post('area_name')
            ]);
            redirect('area/list');
        }

        $this->load->view('area/edit', $data);
    }

    public function delete($id)
    {
        $this->Area_model->delete($id);
        redirect('area/list');
    }
}
