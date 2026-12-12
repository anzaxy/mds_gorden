<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Gallery_model');
    }

    public function index() {
        $this->data['featured'] = $this->Product_model->featured(8);
        if (!$this->data['featured']) { $this->data['featured'] = $this->Product_model->search(NULL, NULL, 8, 0); }
        $this->data['cat_counts'] = $this->Category_model->all_with_count();
        $this->data['photos'] = $this->Gallery_model->all(4);
        $this->render('home', '');
    }

    public function tentang() { $this->render('tentang', 'Tentang Kami'); }
    public function layanan() { $this->render('layanan', 'Layanan'); }

    public function galeri() {
        $this->data['photos'] = $this->Gallery_model->all();
        $this->render('galeri', 'Galeri');
    }

    public function produk() {
        $cat_id = (int) $this->input->get('kategori');
        $cat = $cat_id ? $this->Category_model->find($cat_id) : NULL;
        $this->data['cat_obj'] = $cat;
        $this->setup_product_list($cat ? site_url('produk/kategori/'.$cat->slug) : site_url('produk'), $cat ? $cat->id : NULL);
        $this->render('produk', $cat ? $cat->name : 'Produk');
    }

    public function kategori($slug = '') {
        $cat = $this->Category_model->find_slug($slug);
        if (!$cat) { show_404(); }
        $this->data['cat_obj'] = $cat;
        $this->setup_product_list(site_url('produk/kategori/'.$cat->slug), $cat->id);
        $this->render('produk', $cat->name);
    }

    private function setup_product_list($base_url, $cat_id) {
        $q = trim((string) $this->input->get('q', TRUE));
        $per = 12;
        $page = max(1, (int) $this->input->get('page'));
        $total = $this->Product_model->total($q, $cat_id);

        $this->load->library('pagination');
        $this->pagination->initialize(array(
            'base_url' => $base_url, 'total_rows' => $total, 'per_page' => $per,
            'page_query_string' => TRUE, 'use_page_numbers' => TRUE, 'query_string_segment' => 'page',
            'reuse_query_string' => TRUE, 'num_links' => 1,
            'full_tag_open' => '<ul class="pagination justify-content-center flex-wrap">', 'full_tag_close' => '</ul>',
            'num_tag_open' => '<li class="page-item">', 'num_tag_close' => '</li>',
            'cur_tag_open' => '<li class="page-item active"><span class="page-link">', 'cur_tag_close' => '</span></li>',
            'next_tag_open' => '<li class="page-item">', 'next_tag_close' => '</li>',
            'prev_tag_open' => '<li class="page-item">', 'prev_tag_close' => '</li>',
            'first_link' => FALSE, 'last_link' => FALSE, 'next_link' => '&rsaquo;', 'prev_link' => '&lsaquo;',
            'attributes' => array('class' => 'page-link')
        ));

        $this->data['products'] = $this->Product_model->search($q, $cat_id, $per, ($page - 1) * $per);
        $this->data['pagination'] = $this->pagination->create_links();
        $this->data['q'] = $q;
        $this->data['cat'] = $cat_id;
        $this->data['total'] = $total;
    }

    public function detail($slug = '') {
        $p = $this->Product_model->find_slug($slug);
        if (!$p) { show_404(); }
        $this->data['p'] = $p;
        $this->data['related'] = $this->Product_model->related($p->category_id, $p->id, 4);
        $this->render('detail', $p->name);
    }

    public function kontak() {
        $this->data['errors'] = '';
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[100]');
            $this->form_validation->set_rules('phone', 'Nomor WhatsApp/Telepon', 'trim|required|max_length[30]');
            $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[100]');
            $this->form_validation->set_rules('message', 'Pesan', 'trim|required|min_length[5]|max_length[2000]');
            $spam = trim((string) $this->input->post('website')) !== '';
            if ($this->form_validation->run() && !$spam) {
                $this->load->model('Message_model');
                $this->Message_model->insert(array(
                    'name' => $this->input->post('name', TRUE), 'phone' => $this->input->post('phone', TRUE),
                    'email' => $this->input->post('email', TRUE), 'message' => $this->input->post('message', TRUE)
                ));
                $this->session->set_flashdata('ok', 'Pesan terkirim. Kami akan segera menghubungi Anda.');
                redirect('kontak-kami');
            }
            $this->data['errors'] = validation_errors('<div>', '</div>');
        }
        $this->render('kontak', 'Kontak Kami');
    }
}
