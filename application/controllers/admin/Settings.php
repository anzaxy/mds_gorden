<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends Admin_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(array('Setting_model', 'Admin_model'));
    }

    public function index() {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('company_name', 'Nama perusahaan', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('whatsapp', 'WhatsApp', 'trim|required|max_length[30]');
            $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[100]');
            if ($this->form_validation->run()) {
                foreach ($this->Setting_model->keys as $k) {
                    $this->Setting_model->save($k, (string) $this->input->post($k, TRUE));
                }
                $this->session->set_flashdata('ok', 'Informasi perusahaan disimpan.');
                redirect('admin/settings');
            }
        }
        $this->data['s'] = $this->Setting_model->all();
        $this->render_admin('settings', 'Info Perusahaan');
    }

    public function password() {
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('current', 'Password lama', 'required');
            $this->form_validation->set_rules('new', 'Password baru', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm', 'Konfirmasi password', 'required|matches[new]');
            if ($this->form_validation->run()) {
                $u = $this->Admin_model->find($this->session->userdata('admin_id'));
                if ($u && password_verify((string) $this->input->post('current'), $u->password)) {
                    $this->Admin_model->set_password($u->id, (string) $this->input->post('new'));
                    $this->session->set_flashdata('ok', 'Password diganti.');
                } else {
                    $this->session->set_flashdata('bad', 'Password lama salah.');
                }
            } else {
                $this->session->set_flashdata('bad', strip_tags(validation_errors()));
            }
        }
        redirect('admin/settings');
    }
}
