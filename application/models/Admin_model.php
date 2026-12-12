<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {
    public function find($id) { return $this->db->get_where('admins', array('id' => (int) $id))->row(); }

    public function check($username, $password) {
        $u = $this->db->get_where('admins', array('username' => (string) $username))->row();
        if ($u && password_verify($password, $u->password)) { return $u; }
        return FALSE;
    }

    public function set_password($id, $new) {
        $this->db->where('id', (int) $id)->update('admins', array('password' => password_hash($new, PASSWORD_DEFAULT)));
    }
}
