<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Messages extends Admin_Controller {
    public function index() {
        $this->data['rows'] = $this->Message_model->all();
        $this->render_admin('messages', 'Pesan Masuk');
    }

    public function read($id = 0) {
        if ($this->input->method() === 'post') { $this->Message_model->mark_read($id); }
        redirect('admin/messages');
    }

    public function delete($id = 0) {
        if ($this->input->method() === 'post') {
            $this->Message_model->delete($id);
            $this->session->set_flashdata('ok', 'Pesan dihapus.');
        }
        redirect('admin/messages');
    }
}
