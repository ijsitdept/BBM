<?php
class Master extends CI_Controller {

    public function area() {
        $this->load->model('Area_model');
        $data['areas'] = $this->Area_model->get_all();
        $this->load->view('master/area', $data);
    }

    public function add_area() {
        $this->load->model('Area_model');
        $this->Area_model->insert(['area_name' => $this->input->post('name')]);
        redirect('master/area');
    }

    public function driver() {
        $this->load->model(['Driver_model', 'Area_model']);
        $data['drivers'] = $this->Driver_model->get_all();
        $data['areas'] = $this->Area_model->get_all();
        $this->load->view('master/driver', $data);
    }

    public function vehicle() {
        $this->load->model(['Vehicle_model', 'Area_model']);
        $data['vehicles'] = $this->Vehicle_model->get_all();
        $data['areas'] = $this->Area_model->get_all();
        $this->load->view('master/vehicle', $data);
    }

    public function user() {
        $this->load->model(['User_model', 'Area_model']);
        $data['users'] = $this->User_model->get_all();
        $data['areas'] = $this->Area_model->get_all();
        $this->load->view('master/user', $data);
    }
}
