<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function login() {
        if ($this->session->userdata('admin_id')) { redirect('admin'); }
        $data = array('error' => NULL);
        if ($this->input->method() === 'post') {
            if ((int) $this->session->userdata('lock_until') > time()) {
                $data['error'] = 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.';
            } else {
                $this->load->model('Admin_model');
                $u = $this->Admin_model->check((string) $this->input->post('username', TRUE), (string) $this->input->post('password'));
                if ($u) {
                    $this->session->sess_regenerate(TRUE);
                    $this->session->set_userdata(array('admin_id' => $u->id, 'admin_name' => $u->name));
                    redirect('admin');
                }
                $n = (int) $this->session->userdata('fail') + 1;
                $this->session->set_userdata('fail', $n);
                if ($n >= 5) { $this->session->set_userdata(array('lock_until' => time() + 300, 'fail' => 0)); }
                $data['error'] = 'Username atau password salah.';
            }
        }
        $this->load->view('admin/login', $data);
    }

    public function logout() {
        if ($this->input->method() === 'post') { $this->session->sess_destroy(); }
        redirect('admin/login');
    }
}
