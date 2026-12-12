<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends Admin_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Gallery_model');
    }

    public function index() {
        $this->data['rows'] = $this->Gallery_model->all();
        $this->render_admin('gallery', 'Galeri');
    }

    public function upload() {
        if ($this->input->method() === 'post') {
            if (empty($_FILES['image']['name'])) {
                $this->session->set_flashdata('bad', 'Pilih foto terlebih dahulu.');
            } else {
                list($file, $err) = $this->upload_image('gallery');
                if ($err) { $this->session->set_flashdata('bad', $err); }
                else {
                    $this->Gallery_model->insert(array('title' => $this->input->post('title', TRUE), 'image' => $file));
                    $this->session->set_flashdata('ok', 'Foto ditambahkan.');
                }
            }
        }
        redirect('admin/gallery');
    }

    public function delete($id = 0) {
        if ($this->input->method() === 'post') {
            $g = $this->Gallery_model->find($id);
            if ($g) {
                $this->delete_file('gallery', $g->image);
                $this->Gallery_model->delete($g->id);
                $this->session->set_flashdata('ok', 'Foto dihapus.');
            }
        }
        redirect('admin/gallery');
    }
}
