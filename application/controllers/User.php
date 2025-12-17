<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) redirect('auth');
        if ($this->session->userdata('role') != 'admin') show_error('Akses ditolak', 403);

        $this->load->model('User_model');
        $this->load->model('Area_model'); 
    }

    // List user
    public function list() {
        $data['menu'] = 'users';
        $data['users'] = $this->User_model->get_all();
        $this->load->view('user/list', $data);
    }

    // Add user
    public function add() {
        $data['menu'] = 'users';
        $data['areas'] = $this->Area_model->get_all();

        if($this->input->post()) {
            $post = $this->input->post();
            $insert = [
                'username' => $post['username'],
                'password' => $post['password'], // plaintext
                'full_name'=> $post['full_name'],
                'area_id'  => $post['area_id'] ?: null,
                'role'     => $post['role']
            ];
            $this->User_model->insert($insert);
            redirect('user/list');
        }

        $this->load->view('user/add', $data);
    }

    // Edit user
    public function edit($id) {
        $data['menu'] = 'users';
        $data['user'] = $this->User_model->get_by_id($id);
        $data['areas'] = $this->Area_model->get_all();

        if($this->input->post()) {
            $post = $this->input->post();
            $update = [
                'username' => $post['username'],
                'password' => $post['password'], // kosong = tidak diubah
                'full_name'=> $post['full_name'],
                'area_id'  => $post['area_id'] ?: null,
                'role'     => $post['role']
            ];
            $this->User_model->update($id, $update);
            redirect('user/list');
        }

        $this->load->view('user/edit', $data);
    }

    // Delete user
    public function delete($id) {
        $this->User_model->delete($id);
        redirect('user/list');
    }
}
