<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Area_model extends CI_Model {

    public function get_all()
    {
        return $this->db->get('areas')->result();
    }

    public function get_by_id($area_id)
    {
        return $this->db->where('area_id', $area_id)->get('areas')->row();
    }

    public function insert($data)
    {
        return $this->db->insert('areas', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('area_id', $id)->update('areas', $data);
    }

    public function delete($id)
    {
        return $this->db->where('area_id', $id)->delete('areas');
    }
}
