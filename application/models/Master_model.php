<?php
class Master_model extends CI_Model {

    function getDrivers($area_id) {
        return $this->db->get_where('drivers', ['area_id' => $area_id])->result();
    }

    function getVehicles($area_id) {
        return $this->db->get_where('vehicles', ['area_id' => $area_id])->result();
    }
}
