<?php
class Auth extends CI_Controller {

    public function index() {
        $this->load->view('auth/login');
    }

    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $this->load->model('User_model');
        $user = $this->User_model->login($username, $password);

        if ($user) {
            $this->session->set_userdata([
                'user_id' => $user->user_id,
                'area_id' => $user->area_id,
                'role'    => $user->role,
                'logged_in' => true
            ]);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username/password salah.');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
