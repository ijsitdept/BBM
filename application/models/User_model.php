<?php
class User_model extends CI_Model {

    public function login($username, $password) {
    $this->db->where('username', $username);
    $this->db->where('password', $password); // ← cocok plaintext
    return $this->db->get('users')->row();
}

    public function get_all() {
        return $this->db->get('users')->result();
    }

    public function get_by_id($id) {
        return $this->db->where('user_id', $id)->get('users')->row();
    }

    public function insert($data) {
        // simpan password apa adanya
        return $this->db->insert('users', $data);
    }

    public function update($id, $data) {
        if(isset($data['password']) && $data['password'] === '') {
            unset($data['password']); // kosong = tidak diubah
        }
        return $this->db->where('user_id', $id)->update('users', $data);
    }

    public function delete($id) {
        return $this->db->where('user_id', $id)->delete('users');
    }

}
