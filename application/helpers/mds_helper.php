<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function e($s) { return html_escape((string) $s); }

function wa_link($number, $text = '') {
    $n = preg_replace('/\D/', '', (string) $number);
    if (strpos($n, '0') === 0) { $n = '62'.substr($n, 1); }
    return 'https://wa.me/'.$n.($text !== '' ? '?text='.rawurlencode($text) : '');
}

function upload_url($folder, $file) {
    if ($file && is_file(FCPATH.'uploads/'.$folder.'/'.$file)) {
        return base_url('uploads/'.$folder.'/'.$file);
    }
    return base_url('assets/img/placeholder.svg');
}

function rupiah($n) { return 'Rp '.number_format((float) $n, 0, ',', '.'); }

function set_id_messages() {
    $CI =& get_instance();
    $CI->form_validation->set_message(array(
        'required'    => '{field} wajib diisi.',
        'numeric'     => '{field} harus berupa angka.',
        'integer'     => '{field} tidak valid.',
        'valid_email' => '{field} harus berupa email yang valid.',
        'max_length'  => '{field} terlalu panjang.',
        'min_length'  => '{field} terlalu pendek.',
        'matches'     => '{field} tidak sama.'
    ));
}
