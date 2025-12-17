<?php
class Driver_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // contoh fungsi
    public function get_all() {
        return $this->db->get('drivers')->result();
    }

    public function get_by_area($area_id) {
    return $this->db->where('area_id', $area_id)->get('drivers')->result();
}

}
