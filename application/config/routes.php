<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['tentang-kami'] = 'home/tentang';
$route['produk'] = 'home/produk';
$route['produk/kategori/(:any)'] = 'home/kategori/$1';
$route['produk/(:any)'] = 'home/detail/$1';
$route['layanan'] = 'home/layanan';
$route['galeri'] = 'home/galeri';
$route['kontak-kami'] = 'home/kontak';
$route['admin'] = 'admin/dashboard';
$route['admin/login'] = 'admin/auth/login';
$route['admin/logout'] = 'admin/auth/logout';
