<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {
    public $keys = array('company_name', 'tagline', 'description', 'about_text', 'address', 'whatsapp', 'email', 'work_hours');

    public function all() {
        $out = array();
        foreach ($this->keys as $k) { $out[$k] = ''; }
        foreach ($this->db->get('settings')->result() as $r) { $out[$r->skey] = $r->svalue; }
        return $out;
    }

    public function save($key, $value) {
        $this->db->replace('settings', array('skey' => $key, 'svalue' => $value));
    }
}
