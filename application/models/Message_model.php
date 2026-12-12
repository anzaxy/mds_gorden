<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message_model extends CI_Model {
    public function all($limit = 0) {
        $this->db->order_by('id', 'DESC');
        if ($limit) { $this->db->limit($limit); }
        return $this->db->get('messages')->result();
    }
    public function insert($d) { $this->db->insert('messages', $d); }
    public function mark_read($id) { $this->db->where('id', (int) $id)->update('messages', array('is_read' => 1)); }
    public function delete($id) { $this->db->delete('messages', array('id' => (int) $id)); }
    public function unread_count() { return $this->db->where('is_read', 0)->count_all_results('messages'); }
    public function count_all() { return $this->db->count_all('messages'); }
}
