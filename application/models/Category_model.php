<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {
    public function all() { return $this->db->order_by('id')->get('categories')->result(); }

    public function all_with_count() {
        return $this->db->select('c.*, COUNT(p.id) AS total', FALSE)->from('categories c')
            ->join('products p', 'p.category_id = c.id', 'left')->group_by('c.id')->order_by('c.id')->get()->result();
    }

    public function find($id) { return $this->db->get_where('categories', array('id' => (int) $id))->row(); }

    public function find_slug($slug) { return $this->db->get_where('categories', array('slug' => (string) $slug))->row(); }

    public function save($name, $id = 0) {
        $base = url_title($name, '-', TRUE);
        if ($base === '') { $base = 'kategori'; }
        $slug = $base; $i = 2;
        while ($this->db->where('slug', $slug)->where('id !=', (int) $id)->count_all_results('categories') > 0) { $slug = $base.'-'.$i++; }
        $d = array('name' => $name, 'slug' => $slug);
        if ($id) { $this->db->where('id', (int) $id)->update('categories', $d); } else { $this->db->insert('categories', $d); }
    }

    public function count_products($id) { return $this->db->where('category_id', (int) $id)->count_all_results('products'); }
    public function delete($id) { $this->db->delete('categories', array('id' => (int) $id)); }
    public function count_all() { return $this->db->count_all('categories'); }
}
