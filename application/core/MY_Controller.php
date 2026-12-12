<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    public $data = array();

    public function __construct() {
        parent::__construct();
        set_id_messages();
        $this->load->model(array('Setting_model', 'Category_model', 'Product_model'));
        $this->data['cfg'] = $this->Setting_model->all();
        $this->data['nav_cats'] = $this->Category_model->all();
    }

    protected function render($view, $title = '') {
        $this->data['title'] = $title;
        $this->load->view('public/header', $this->data);
        $this->load->view('public/'.$view, $this->data);
        $this->load->view('public/footer', $this->data);
    }
}

class Admin_Controller extends CI_Controller {
    public $data = array();

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) { redirect('admin/login'); }
        set_id_messages();
        $this->load->model('Message_model');
        $this->data['unread'] = $this->Message_model->unread_count();
        $this->data['admin_name'] = $this->session->userdata('admin_name');
    }

    protected function render_admin($view, $title) {
        $this->data['title'] = $title;
        $this->load->view('admin/layout_top', $this->data);
        $this->load->view('admin/'.$view, $this->data);
        $this->load->view('admin/layout_bottom');
    }

    // Mengembalikan array(nama_file, pesan_error)
    protected function upload_image($folder, $field = 'image') {
        $dir = FCPATH.'uploads/'.$folder.'/';
        if (!is_dir($dir)) { @mkdir($dir, 0755, TRUE); }
        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path' => $dir, 'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => 3072, 'encrypt_name' => TRUE
        ));
        if (!$this->upload->do_upload($field)) {
            return array(NULL, 'Gagal mengunggah foto. Gunakan JPG, PNG, atau WEBP maksimal 3 MB.');
        }
        $f = $this->upload->data();
        if ($f['image_width'] > 1200 || $f['image_height'] > 1200) {
            $this->load->library('image_lib');
            $this->image_lib->initialize(array(
                'image_library' => 'gd2', 'source_image' => $f['full_path'],
                'maintain_ratio' => TRUE, 'width' => 1200, 'height' => 1200
            ));
            $this->image_lib->resize();
            $this->image_lib->clear();
        }
        return array($f['file_name'], NULL);
    }

    protected function delete_file($folder, $name) {
        if ($name) {
            $p = FCPATH.'uploads/'.$folder.'/'.$name;
            if (is_file($p)) { @unlink($p); }
        }
    }
}
