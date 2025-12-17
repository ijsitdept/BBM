<?php
class Bbm_type_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('brand ASC, bbm_name ASC')
            ->get('master_bbm_type')
            ->result();
    }
}
