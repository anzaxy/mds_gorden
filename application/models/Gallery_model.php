<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {
    public function all($limit = 0) {
        $this->db->order_by('id', 'DESC');
        if ($limit) { $this->db->limit($limit); }
        return $this->db->get('gallery')->result();
    }
    public function find($id) { return $this->db->get_where('gallery', array('id' => (int) $id))->row(); }
    public function insert($d) { $this->db->insert('gallery', $d); }
    public function delete($id) { $this->db->delete('gallery', array('id' => (int) $id)); }
    public function count_all() { return $this->db->count_all('gallery'); }
}
