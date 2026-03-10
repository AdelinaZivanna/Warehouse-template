<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manajer extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    private function _render($view, $data) {
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar_manajer', $data); // Pastikan buat sidebar khusus manajer
        $this->load->view('layout/topbar', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }

    public function index() {
        $data['title'] = 'Dashboard Manajer';
        $data['total_produk'] = 45;
        $data['stok_limit'] = 3;
        $data['masuk_hari_ini'] = 12;
        $data['total_supplier'] = 8;

        $this->_render('manajer/index', $data);
    }

    public function stok_barang() {
        $data['title'] = 'Monitoring Stok Barang';
        $data['products'] = [
            [
                'sku' => 'LAP-001', 
                'name' => 'Laptop ASUS', 
                'category_name' => 'Elektronik', 
                'stock' => 2, 
                'min_stock' => 5, 
                'unit' => 'Unit'
            ],
            [
                'sku' => 'MOU-002', 
                'name' => 'Mouse Logitech', 
                'category_name' => 'Aksesoris', 
                'stock' => 15, 
                'min_stock' => 5, 
                'unit' => 'Pcs'
            ]
        ];
        $this->_render('manajer/stok_barang', $data);
    }

    public function laporan_masuk() {
        $data['title'] = 'Laporan Barang Masuk';
        $data['ins'] = [
            ['datetime' => '2026-03-10 09:00', 'product_name' => 'Laptop ASUS', 'supplier_name' => 'PT. Global', 'qty' => 10, 'user_name' => 'Budi Staff']
        ];
        $this->_render('manajer/laporan_masuk', $data);
    }

    public function laporan_keluar() {
        $data['title'] = 'Laporan Barang Keluar';
        $data['outs'] = [
            ['datetime' => '2026-03-10 14:00', 'product_name' => 'Mouse Logitech', 'qty' => 5, 'user_name' => 'Siti Staff']
        ];
        $this->_render('manajer/laporan_keluar', $data);
    }
}