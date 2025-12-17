<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bbm_model extends CI_Model
{
    /* ================= GET BY ID ================= */
    /* ================= GET BY ID ================= */
    public function get_by_id($id)
    {
        return $this->db
            ->select('
                b.bbm_id,
                b.user_id,
                b.area_id,
                b.driver_id,
                b.vehicle_id,
                b.vehicle_code,
                b.rute,
                b.bbm_rp,
                b.bbm_liter,
                b.km_awal,
                b.km_akhir,
                b.km_total,
                b.created_at,
                b.bbm_type_id,

                d.driver_name,
                v.vehicle_name,
                u.username AS user_name,
                a.area_name,
                t.bbm_name AS bbm_type_name,

                CASE WHEN b.nota_bbm IS NULL THEN 0 ELSE 1 END AS has_nota_bbm,
                CASE WHEN b.nota_penginapan IS NULL THEN 0 ELSE 1 END AS has_nota_penginapan
            ', false)
            ->from('bbm_usage b')
            ->join('drivers d', 'd.driver_id = b.driver_id', 'left')
            ->join('vehicles v', 'v.vehicle_id = b.vehicle_id', 'left')
            ->join('users u', 'u.user_id = b.user_id', 'left')
            ->join('areas a', 'a.area_id = b.area_id', 'left')
            ->join('master_bbm_type t', 't.bbm_type_id = b.bbm_type_id', 'left')
            ->where('b.bbm_id', $id)
            ->get()
            ->row();
    }

    /* ================= GET BINARY FILE ================= */
    public function get_binary_by_id($id)
    {
        return $this->db
            ->select('nota_bbm, nota_penginapan')
            ->where('bbm_id', $id)
            ->get('bbm_usage')
            ->row();
    }

    /* ================= INSERT ================= */
    public function insert($data)
    {
        if (empty($data['user_id'])) throw new Exception('User ID kosong');

        $nota_bbm = !empty($_FILES['nota_bbm']['tmp_name']) ? fopen($_FILES['nota_bbm']['tmp_name'], 'rb') : null;
        $nota_penginapan = !empty($_FILES['nota_penginapan']['tmp_name']) ? fopen($_FILES['nota_penginapan']['tmp_name'], 'rb') : null;

        $sql = "
            INSERT INTO bbm_usage (
                user_id, area_id, driver_id, vehicle_id, vehicle_code,
                rute, bbm_type_id,
                bbm_rp, bbm_liter,
                km_awal, km_akhir,
                nota_bbm, nota_penginapan
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $params = [
            [$data['user_id'], SQLSRV_PARAM_IN],
            [$data['area_id'], SQLSRV_PARAM_IN],
            [$data['driver_id'], SQLSRV_PARAM_IN],
            [$data['vehicle_id'], SQLSRV_PARAM_IN],
            [$data['vehicle_code'], SQLSRV_PARAM_IN],
            [$data['rute'], SQLSRV_PARAM_IN],
            [$data['bbm_type_id'], SQLSRV_PARAM_IN],
            [$data['bbm_rp'], SQLSRV_PARAM_IN],
            [$data['bbm_liter'], SQLSRV_PARAM_IN],
            [$data['km_awal'], SQLSRV_PARAM_IN],
            [$data['km_akhir'], SQLSRV_PARAM_IN],
            [
                $nota_bbm,
                SQLSRV_PARAM_IN,
                SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY),
                SQLSRV_SQLTYPE_VARBINARY('max')
            ],
            [
                $nota_penginapan,
                SQLSRV_PARAM_IN,
                SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY),
                SQLSRV_SQLTYPE_VARBINARY('max')
            ],
        ];

        $stmt = sqlsrv_query($this->db->conn_id, $sql, $params);
        if (!$stmt) {
            print_r(sqlsrv_errors());
            die;
        }
    }

    /* ================= DELETE ================= */
    public function delete($id)
    {
        return $this->db
            ->where('bbm_id', $id)
            ->delete('bbm_usage');
    }

    /* ================= GET BY AREA ================= */
    public function get_by_area($area_id)
    {
        return $this->db
            ->where('area_id', $area_id)
            ->get('bbm_usage')
            ->result();
    }

    /* ================= GET ALL ================= */
    /* ================= GET ALL ================= */
    public function get_all($filters = [])
    {
        $this->db->select('bbm_usage.*, 
            users.username AS user_name,
            areas.area_name,
            drivers.driver_name, 
            vehicles.vehicle_name, vehicles.vehicle_code,
            t.bbm_name AS bbm_type_name');
        $this->db->from('bbm_usage');
        $this->db->join('users', 'users.user_id = bbm_usage.user_id', 'left');
        $this->db->join('areas', 'areas.area_id = bbm_usage.area_id', 'left');
        $this->db->join('drivers', 'drivers.driver_id = bbm_usage.driver_id', 'left');
        $this->db->join('vehicles', 'vehicles.vehicle_id = bbm_usage.vehicle_id', 'left');
        $this->db->join('master_bbm_type t', 't.bbm_type_id = bbm_usage.bbm_type_id', 'left');

        if (!empty($filters['area_id'])) {
            $this->db->where('bbm_usage.area_id', $filters['area_id']);
        }
        if (!empty($filters['start'])) {
            $this->db->where('bbm_usage.created_at >=', $filters['start']);
        }
        if (!empty($filters['end'])) {
            $this->db->where('bbm_usage.created_at <=', $filters['end']);
        }

        $this->db->order_by('bbm_usage.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /* ================= GET FILTERED BBM ================= */
    public function get_filtered_bbm($start, $end, $area_id = null)
    {
        $this->db->select('
            b.bbm_id,
            b.user_id,
            b.area_id,
            b.driver_id,
            b.vehicle_id,
            b.vehicle_code,
            b.rute,
            b.bbm_rp,
            b.bbm_liter,
            b.km_awal,
            b.km_akhir,
            b.km_total,
            b.created_at,
            b.bbm_type_id,

            u.username AS user_name,
            a.area_name,
            d.driver_name,
            v.vehicle_name,
            t.bbm_name AS bbm_type_name,

            CASE WHEN b.nota_bbm IS NULL THEN 0 ELSE 1 END AS has_nota_bbm,
            CASE WHEN b.nota_penginapan IS NULL THEN 0 ELSE 1 END AS has_nota_penginapan
        ', false);

        $this->db->from('bbm_usage b');
        $this->db->join('users u', 'u.user_id = b.user_id', 'left');
        $this->db->join('areas a', 'a.area_id = b.area_id', 'left');
        $this->db->join('drivers d', 'd.driver_id = b.driver_id', 'left');
        $this->db->join('vehicles v', 'v.vehicle_id = b.vehicle_id', 'left');
        $this->db->join('master_bbm_type t', 't.bbm_type_id = b.bbm_type_id', 'left');

        if ($start && $end) {
            $this->db->where('b.created_at >=', $start . ' 00:00:00');
            $this->db->where('b.created_at <=', $end . ' 23:59:59');
        }
        if ($area_id) {
            $this->db->where('b.area_id', $area_id);
        }

        return $this->db->order_by('b.created_at', 'DESC')->get()->result();
    }

    /* ================= CHART BY VEHICLE ================= */
    public function chart_by_vehicle_code($start, $end, $area_id = null)
    {
        $this->db->select('
            vehicle_code,
            SUM(bbm_liter) AS total_liter,
            SUM(bbm_rp) AS total_rp
        ');
        $this->db->from('bbm_usage');
        $this->db->where('created_at >=', $start . ' 00:00:00');
        $this->db->where('created_at <=', $end . ' 23:59:59');

        if ($area_id) {
            $this->db->where('area_id', $area_id);
        }

        $this->db->group_by('vehicle_code');
        $this->db->order_by('total_rp', 'DESC');

        return $this->db->get()->result();
    }

    /* ================= PIE CHART BBM ================= */
    public function get_pie_bbm($start, $end, $area_id = null)
    {
        $this->db->select('
            t.bbm_name,
            SUM(b.bbm_liter) AS total_liter,
            SUM(b.bbm_rp) AS total_rp
        ');
        $this->db->from('bbm_usage b');
        $this->db->join('master_bbm_type t', 't.bbm_type_id = b.bbm_type_id', 'left');
        $this->db->where('b.created_at >=', $start . ' 00:00:00');
        $this->db->where('b.created_at <=', $end . ' 23:59:59');

        if ($area_id) {
            $this->db->where('b.area_id', $area_id);
        }

        $this->db->group_by('t.bbm_name');

        return $this->db->get()->result();
    }

    /* ================= TABLE BBM ================= */
    public function get_table_bbm($start, $end, $area_id = null)
    {
        $this->db->select('
            b.vehicle_code,
            t.bbm_name,
            SUM(b.bbm_liter) AS total_liter,
            SUM(b.bbm_rp) AS total_rp
        ');
        $this->db->from('bbm_usage b');
        $this->db->join('master_bbm_type t', 't.bbm_type_id = b.bbm_type_id', 'left');
        $this->db->where('b.created_at >=', $start . ' 00:00:00');
        $this->db->where('b.created_at <=', $end . ' 23:59:59');

        if ($area_id) {
            $this->db->where('b.area_id', $area_id);
        }

        $this->db->group_by(['b.vehicle_code', 't.bbm_name']);
        $this->db->order_by('b.vehicle_code', 'ASC');

        return $this->db->get()->result();
    }

    /* ================= GET BBM BY MONTH ================= */
    public function get_bbm_by_month($area_id, $month, $year)
    {
        $this->db->select('DAY(created_at) as tgl, SUM(bbm_liter) as total_liter, SUM(bbm_rp) as total_rp');
        $this->db->from('bbm_usage');

        if ($area_id) {
            $this->db->where('area_id', $area_id);
        }

        $this->db->where('MONTH(created_at)', $month);
        $this->db->where('YEAR(created_at)', $year);
        $this->db->group_by('DAY(created_at)');
        $this->db->order_by('DAY(created_at)', 'ASC');

        return $this->db->get()->result();
    }

    /* ================= TABLE BBM DETAIL ================= */
    public function get_table_bbm_detail($start, $end, $area_id = null)
{
    $this->db->select('
        bu.bbm_id,
        bu.created_at,

        bu.km_awal,
        bu.km_akhir,
        (bu.km_akhir - bu.km_awal) AS km_total,

        bu.bbm_liter,
        bu.bbm_rp,

        v.vehicle_code,
        v.vehicle_name,

        d.driver_name,
        u.username AS user_name,
        a.area_name,

        bt.bbm_name AS bbm_type_name,

        CASE WHEN bu.nota_bbm IS NOT NULL THEN 1 ELSE 0 END AS has_nota_bbm,
        CASE WHEN bu.nota_penginapan IS NOT NULL THEN 1 ELSE 0 END AS has_nota_penginapan
    ', false);

    $this->db->from('bbm_usage bu');
    $this->db->join('vehicles v', 'v.vehicle_id = bu.vehicle_id', 'left');
    $this->db->join('drivers d', 'd.driver_id = bu.driver_id', 'left');
    $this->db->join('users u', 'u.user_id = bu.user_id', 'left');
    $this->db->join('areas a', 'a.area_id = bu.area_id', 'left');
    $this->db->join('master_bbm_type bt', 'bt.bbm_type_id = bu.bbm_type_id', 'left');

    $this->db->where('bu.created_at >=', $start . ' 00:00:00');
    $this->db->where('bu.created_at <=', $end . ' 23:59:59');

    if (!empty($area_id)) {
        $this->db->where('bu.area_id', $area_id);
    }

    $this->db->order_by('bu.created_at', 'DESC');

    return $this->db->get()->result();
}

}
