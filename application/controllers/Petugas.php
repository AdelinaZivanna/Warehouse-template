<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Petugas extends CI_Controller {

    private function _render($view, $data) {
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar_petugas', $data); // Sidebar khusus petugas
        $this->load->view('layout/topbar', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }

    public function index() {
        $data['title'] = 'Dashboard Petugas Gudang';
        $data['total_produk'] = 45;
        $data['stok_limit'] = 3;
        $data['stok_produk'] = [
            ['name' => 'Laptop ASUS', 'stock' => 2, 'min_stock' => 5, 'unit' => 'Unit'],
            ['name' => 'Mouse Logitech', 'stock' => 15, 'min_stock' => 5, 'unit' => 'Pcs']
        ];
        $this->_render('petugas/index', $data);
    }

    public function barang_masuk() {
        $data['title'] = 'Riwayat Barang Masuk';
        $data['ins'] = [
            ['datetime' => '2026-03-10 09:00', 'product_name' => 'Laptop ASUS', 'qty' => 10, 'supplier_name' => 'PT. Global', 'user_name' => 'Adelina (Anda)']
        ];
        $this->_render('petugas/barang_masuk', $data);
    }

    public function in_create() {
        $data['title'] = 'Input Barang Masuk';
        $data['products'] = [['id' => 1, 'name' => 'Laptop ASUS', 'stock' => 2]];
        $data['suppliers'] = [['id' => 1, 'name' => 'PT. Global']];
        $this->_render('petugas/in_create', $data);
    }

    public function barang_keluar() {
        $data['title'] = 'Riwayat Barang Keluar';
        $data['outs'] = [
            ['datetime' => '2026-03-10 14:00', 'product_name' => 'Mouse Logitech', 'destination' => 'Toko Cabang Depok', 'qty' => 5, 'user_name' => 'Adelina (Anda)']
        ];
        $this->_render('petugas/barang_keluar', $data);
    }

    public function out_create() {
        $data['title'] = 'Catat Barang Keluar';
        $data['products'] = [['id' => 1, 'sku' => 'LAP-001', 'name' => 'Laptop ASUS', 'stock' => 12]];
        $this->_render('petugas/out_create', $data);
    }

    public function in_add() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Barang masuk berhasil dicatat & stok bertambah!</div>');
        redirect('petugas/barang_masuk');
    }

    public function out_add() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Barang keluar berhasil dicatat & stok berkurang!</div>');
        redirect('petugas/barang_keluar');
    }
}