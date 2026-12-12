<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller {
    public function index() {
        $this->load->model(array('Product_model', 'Category_model', 'Gallery_model'));
        $this->data['n_products'] = $this->Product_model->count_all();
        $this->data['n_cats'] = $this->Category_model->count_all();
        $this->data['n_gallery'] = $this->Gallery_model->count_all();
        $this->data['n_messages'] = $this->Message_model->count_all();
        $this->data['latest'] = $this->Message_model->all(5);
        $this->render_admin('dashboard', 'Dashboard');
    }
}
