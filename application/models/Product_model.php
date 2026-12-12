<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {
    private function base($q, $cat) {
        $this->db->from('products p')->join('categories c', 'c.id = p.category_id', 'left');
        if ($q !== NULL && $q !== '') {
            $this->db->group_start()->like('p.name', $q)->or_like('p.description', $q)->group_end();
        }
        if ($cat) { $this->db->where('p.category_id', (int) $cat); }
    }

    public function search($q = NULL, $cat = NULL, $limit = 12, $offset = 0) {
        $this->db->select('p.*, c.name AS category_name, c.slug AS category_slug');
        $this->base($q, $cat);
        return $this->db->order_by('p.id', 'DESC')->limit($limit, $offset)->get()->result();
    }

    public function total($q = NULL, $cat = NULL) { $this->base($q, $cat); return $this->db->count_all_results(); }

    public function featured($n = 8) {
        return $this->db->select('p.*, c.name AS category_name')->from('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')->where('p.is_featured', 1)
            ->order_by('p.id', 'DESC')->limit($n)->get()->result();
    }

    public function related($cat, $exclude, $n = 4) {
        return $this->db->select('p.*, c.name AS category_name')->from('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')->where('p.category_id', (int) $cat)
            ->where('p.id !=', (int) $exclude)->order_by('p.id', 'DESC')->limit($n)->get()->result();
    }

    public function find($id) { return $this->db->get_where('products', array('id' => (int) $id))->row(); }

    public function find_slug($slug) {
        return $this->db->select('p.*, c.name AS category_name, c.slug AS category_slug')->from('products p')
            ->join('categories c', 'c.id = p.category_id', 'left')->where('p.slug', $slug)->get()->row();
    }

    public function unique_slug($name, $except = 0) {
        $base = url_title($name, '-', TRUE);
        if ($base === '') { $base = 'produk'; }
        $slug = $base; $i = 2;
        while ($this->db->where('slug', $slug)->where('id !=', (int) $except)->count_all_results('products') > 0) { $slug = $base.'-'.$i++; }
        return $slug;
    }

    public function insert($d) { $this->db->insert('products', $d); return $this->db->insert_id(); }
    public function update($id, $d) { $this->db->where('id', (int) $id)->update('products', $d); }
    public function delete($id) { $this->db->delete('products', array('id' => (int) $id)); }
    public function count_all() { return $this->db->count_all('products'); }
}
