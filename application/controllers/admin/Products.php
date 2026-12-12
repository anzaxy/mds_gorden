<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends Admin_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(array('Product_model', 'Category_model'));
    }

    public function index() {
        $q = trim((string) $this->input->get('q', TRUE));
        $this->data['q'] = $q;
        $this->data['rows'] = $this->Product_model->search($q, NULL, 500, 0);
        $this->render_admin('products', 'Produk');
    }

    public function add() { $this->form_page(NULL); }

    public function edit($id = 0) {
        $p = $this->Product_model->find($id);
        if (!$p) { show_404(); }
        $this->form_page($p);
    }

    public function delete($id = 0) {
        if ($this->input->method() === 'post') {
            $p = $this->Product_model->find($id);
            if ($p) {
                $this->delete_file('products', $p->image);
                $this->Product_model->delete($p->id);
                $this->session->set_flashdata('ok', 'Produk dihapus.');
            }
        }
        redirect('admin/products');
    }

    private function form_page($p) {
        $this->data['p'] = $p;
        $this->data['cats'] = $this->Category_model->all();
        $this->data['err'] = NULL;
        $this->form_validation->set_rules('name', 'Nama produk', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('category_id', 'Kategori', 'required|integer');
        $this->form_validation->set_rules('price', 'Harga', 'trim|numeric');
        $this->form_validation->set_rules('description', 'Deskripsi', 'trim|max_length[3000]');
        if ($this->form_validation->run()) {
            $img = $p ? $p->image : NULL;
            if (!empty($_FILES['image']['name'])) {
                list($file, $err) = $this->upload_image('products');
                if ($err) { $this->data['err'] = $err; }
                else { if ($p) { $this->delete_file('products', $p->image); } $img = $file; }
            }
            if (!$this->data['err']) {
                $name = $this->input->post('name', TRUE);
                $price = trim((string) $this->input->post('price'));
                $d = array(
                    'category_id' => (int) $this->input->post('category_id'),
                    'name' => $name,
                    'slug' => $this->Product_model->unique_slug($name, $p ? $p->id : 0),
                    'description' => $this->input->post('description', TRUE),
                    'price' => ($price === '') ? NULL : $price,
                    'is_featured' => $this->input->post('is_featured') ? 1 : 0,
                    'image' => $img
                );
                if ($p) { $this->Product_model->update($p->id, $d); } else { $this->Product_model->insert($d); }
                $this->session->set_flashdata('ok', 'Produk disimpan.');
                redirect('admin/products');
            }
        }
        $this->render_admin('product_form', $p ? 'Edit Produk' : 'Tambah Produk');
    }
}
