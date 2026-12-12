<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends Admin_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Category_model');
    }

    public function index() {
        $this->data['rows'] = $this->Category_model->all_with_count();
        $edit = (int) $this->input->get('edit');
        $this->data['edit'] = $edit ? $this->Category_model->find($edit) : NULL;
        $this->render_admin('categories', 'Kategori');
    }

    public function save() {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama kategori', 'trim|required|max_length[100]');
            if ($this->form_validation->run()) {
                $this->Category_model->save($this->input->post('name', TRUE), (int) $this->input->post('id'));
                $this->session->set_flashdata('ok', 'Kategori disimpan.');
            } else {
                $this->session->set_flashdata('bad', strip_tags(validation_errors()));
            }
        }
        redirect('admin/categories');
    }

    public function delete($id = 0) {
        if ($this->input->method() === 'post') {
            if ($this->Category_model->count_products($id) > 0) {
                $this->session->set_flashdata('bad', 'Kategori masih memiliki produk. Pindahkan atau hapus produknya dulu.');
            } else {
                $this->Category_model->delete($id);
                $this->session->set_flashdata('ok', 'Kategori dihapus.');
            }
        }
        redirect('admin/categories');
    }
}
