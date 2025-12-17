<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    protected $user;
    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->user = (object) [
          'id' => $this->session->userdata('user_id'),
          'username' => $this->session->userdata('username'),
          'fullname' => $this->session->userdata('full_name'),
          'area_id' => $this->session->userdata('area_id'),
          'role' => $this->session->userdata('role')
        ];
    }

    // pastikan user login
    protected function require_login(){
        if(!$this->user->id){
            redirect('auth');
            exit;
        }
    }

    // pastikan role tertentu (atau lebih dari satu)
    protected function require_role($roles = []){
        $this->require_login();
        if(is_string($roles)) $roles = [$roles];
        if(!in_array($this->user->role, $roles)){
            show_error('Access denied', 403);
            exit;
        }
    }

    // untuk admin-area or global admin
    protected function only_admin_or_area($area_id){
        $this->require_login();
        if($this->user->role === 'admin') return true;
        if($this->user->area_id != $area_id){
            show_error('Access denied (area mismatch)', 403);
            exit;
        }
        return true;
    }
}
