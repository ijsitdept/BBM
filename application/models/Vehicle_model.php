<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vehicle_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        $this->db->select('v.*, a.area_name');
        $this->db->from('vehicles v');
        $this->db->join('areas a', 'a.area_id = v.area_id', 'left');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('vehicle_id', $id)->get('vehicles')->row();
    }

    public function insert($data)
{
    $conn = $this->db->conn_id;

    $sql = "
        INSERT INTO vehicles (
            vehicle_code,
            vehicle_name,
            area_id,
            photo_front,
            photo_back,
            photo_left,
            photo_right
        ) VALUES (?, ?, ?, ?, ?, ?, ?)
    ";

    $params = [
        [$data['vehicle_code'], SQLSRV_PARAM_IN],
        [$data['vehicle_name'], SQLSRV_PARAM_IN],
        [$data['area_id'], SQLSRV_PARAM_IN],

        // 🔴 BINARY — HARUS EXPLICIT
        [$data['photo_front'], SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY), SQLSRV_SQLTYPE_IMAGE],
        [$data['photo_back'],  SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY), SQLSRV_SQLTYPE_IMAGE],
        [$data['photo_left'],  SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY), SQLSRV_SQLTYPE_IMAGE],
        [$data['photo_right'], SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY), SQLSRV_SQLTYPE_IMAGE],
    ];

    $stmt = sqlsrv_prepare($conn, $sql, $params);

    if (!$stmt) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (!sqlsrv_execute($stmt)) {
        die(print_r(sqlsrv_errors(), true));
    }

    return true;
}


    public function update($id, $data)
    {
        return $this->db->where('vehicle_id', $id)->update('vehicles', $data);
    }

    public function delete($id)
    {
        return $this->db->where('vehicle_id', $id)->delete('vehicles');
    }

    public function get_by_area($area_id)
{
    $this->db->where('area_id', $area_id);
    $this->db->order_by('vehicle_name', 'ASC');
    return $this->db->get('vehicles')->result();
}

public function get_vehicle_image($vehicle_id, $column)
{
    // whitelist kolom agar aman
    $allowed = ['photo_front', 'photo_back', 'photo_left', 'photo_right'];
    if (!in_array($column, $allowed)) {
        return null;
    }

    return $this->db
        ->select($column)
        ->where('vehicle_id', $vehicle_id)
        ->get('vehicles')
        ->row();
}



}
