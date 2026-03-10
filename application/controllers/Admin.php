<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    private function _render($view, $data = []) {
        $this->load->view('layout/admin/header', $data);
        $this->load->view('layout/admin/sidebar');
        $this->load->view('layout/admin/topbar');
        $this->load->view($view, $data);
        $this->load->view('layout/admin/footer');
    }

    public function index() {
        $data['title'] = 'Dashboard Admin';
        
        $data['total_produk'] = 120;
        $data['stok_limit']   = 5;
        $data['total_supplier'] = 12;
        $data['masuk_hari_ini'] = 45;

        $this->_render('admin/dashboard', $data);
    }

    public function categories() {
        $data['title'] = 'Data Kategori';
        $data['categories'] = [
            ['id' => 1, 'name' => 'Elektronik'],
            ['id' => 2, 'name' => 'Alat Tulis'],
            ['id' => 3, 'name' => 'Perabotan']
        ];
        $this->_render('admin/categories/index', $data);
    }

    public function category_create() {
        $data['title'] = 'Tambah Kategori';
        $this->_render('admin/categories/create', $data);
    }

    public function category_edit($id) {
        $data['title'] = 'Edit Kategori';
        $data['category'] = ['id' => $id, 'name' => 'Contoh Kategori ' . $id];
        $this->_render('admin/categories/edit', $data);
    }

    public function category_store() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Kategori berhasil ditambah! (Data Dummy)</div>');
        redirect('admin/categories');
    }

    public function category_update() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-info">Kategori berhasil diupdate! (Data Dummy)</div>');
        redirect('admin/categories');
    }

    public function category_delete($id) {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Kategori berhasil dihapus! (Data Dummy)</div>');
        redirect('admin/categories');
    }

    public function products() {
        $data['title'] = 'Data Barang Gudang';
        
        $data['products'] = [
            [
                'id' => 1, 'sku' => 'BRG-001', 'name' => 'Laptop ASUS ROG', 
                'category_name' => 'Elektronik', 'stock' => 10, 'min_stock' => 5, 'unit' => 'Unit'
            ],
            [
                'id' => 2, 'sku' => 'BRG-002', 'name' => 'Kertas A4 70gr', 
                'category_name' => 'ATK', 'stock' => 3, 'min_stock' => 5, 'unit' => 'Rim'
            ] 
        ];
        
        $this->_render('admin/products/index', $data);
    }

    public function product_create() {
        $data['title'] = 'Tambah Barang';
        $data['categories'] = [
            ['id' => 1, 'name' => 'Elektronik'],
            ['id' => 2, 'name' => 'ATK']
        ];
        $this->_render('admin/products/create', $data);
    }

    public function product_edit($id) {
        $data['title'] = 'Edit Barang';
        $data['categories'] = [
            ['id' => 1, 'name' => 'Elektronik'],
            ['id' => 2, 'name' => 'ATK']
        ];

        $data['product'] = [
            'id' => $id, 'sku' => 'BRG-001', 'name' => 'Laptop ASUS ROG', 
            'category_id' => 1, 'unit' => 'Unit', 'min_stock' => 5
        ];
        $this->_render('admin/products/edit', $data);
    }

    public function product_store() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Barang Berhasil Ditambahkan!</div>');
        redirect('admin/products');
    }

    public function product_update() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-info">Barang Berhasil Diperbarui!</div>');
        redirect('admin/products');
    }

    public function product_delete($id) {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Barang Berhasil Dihapus!</div>');
        redirect('admin/products');
    }

    public function suppliers() {
        $data['title'] = 'Data Supplier';
        $data['suppliers'] = [
            ['id' => 1, 'name' => 'PT. Maju Mundur', 'phone' => '08123456789', 'address' => 'Jakarta'],
            ['id' => 2, 'name' => 'CV. Sumber Makmur', 'phone' => '08987654321', 'address' => 'Surabaya']
        ];
        $this->_render('admin/suppliers/index', $data);
    }

    public function supplier_create() {
        $data['title'] = 'Tambah Supplier';
        $this->_render('admin/suppliers/create', $data);
    }

    public function supplier_edit($id) {
        $data['title'] = 'Edit Supplier';
        $data['supplier'] = [
            'id' => $id, 
            'name' => 'PT. Maju Mundur', 
            'phone' => '08123456789', 
            'address' => 'Jakarta'
        ];
        $this->_render('admin/suppliers/edit', $data);
    }

    public function supplier_store() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Supplier baru berhasil ditambahkan!</div>');
        redirect('admin/suppliers');
    }

    public function supplier_update() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-info">Data supplier berhasil diperbarui!</div>');
        redirect('admin/suppliers');
    }

    public function supplier_delete($id) {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Supplier telah dihapus!</div>');
        redirect('admin/suppliers');
    }

    public function transaction_in() {
        $data['title'] = 'Riwayat Barang Masuk';
        $data['ins'] = [
            [
                'datetime' => '2026-03-10 10:00:00',
                'product_name' => 'Laptop ASUS ROG',
                'supplier_name' => 'PT. Maju Mundur',
                'qty' => 5,
                'user_name' => 'Administrator'
            ]
        ];
        $this->_render('admin/transactions/in_index', $data);
    }

    public function in_create() {
        $data['title'] = 'Catat Barang Masuk';
        $data['products'] = [['id' => 1, 'sku' => 'BRG-001', 'name' => 'Laptop ASUS ROG', 'stock' => 10]];
        $data['suppliers'] = [['id' => 1, 'name' => 'PT. Maju Mundur']];
        $this->_render('admin/transactions/in_create', $data);
    }

    public function transaction_out() {
        $data['title'] = 'Riwayat Barang Keluar';
        $data['outs'] = [
            [
                'datetime' => '2026-03-10 14:00:00',
                'product_name' => 'Kertas A4',
                'qty' => 2,
                'destination' => 'Cabang Depok',
                'user_name' => 'Administrator'
            ]
        ];
        $this->_render('admin/transactions/out_index', $data);
    }

    public function out_create() {
        $data['title'] = 'Catat Barang Keluar';
        $data['products'] = [['id' => 2, 'sku' => 'BRG-002', 'name' => 'Kertas A4', 'stock' => 8]];
        $this->_render('admin/transactions/out_create', $data);
    }

    public function report_in() {
        $data['title'] = 'Laporan Barang Masuk';
        $data['ins'] = [
            [
                'datetime' => '2026-03-10 10:00:00',
                'product_name' => 'Laptop ASUS ROG',
                'supplier_name' => 'PT. Maju Mundur',
                'qty' => 5,
                'user_name' => 'Administrator'
            ]
        ];
        $this->load->view('admin/reports/print_in', $data);
    }

    public function report_out() {
        $data['title'] = 'Laporan Barang Keluar';
        $data['outs'] = [
            [
                'datetime' => '2026-03-10 14:00:00',
                'product_name' => 'Kertas A4',
                'qty' => 2,
                'user_name' => 'Administrator'
            ]
        ];
        $this->load->view('admin/reports/print_out', $data);
    }

    public function users() {
        $data['title'] = 'Manajemen Pengguna';
        $data['users'] = [
            ['id' => 1, 'name' => 'Adelina Zivanna', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Budi Staff', 'email' => 'petugas@gmail.com', 'role' => 'petugas'],
            ['id' => 3, 'name' => 'Siti Manager', 'email' => 'manager@gmail.com', 'role' => 'manajer']
        ];
        $this->_render('admin/users/index', $data);
    }

    public function user_create() {
        $data['title'] = 'Tambah Pengguna Baru';
        $this->_render('admin/users/create', $data);
    }

    public function user_edit($id) {
        $data['title'] = 'Edit Data Pengguna';
        $data['user'] = [
            'id' => $id, 
            'name' => 'Adelina Zivanna', 
            'email' => 'admin@gmail.com', 
            'role' => 'admin'
        ];
        $this->_render('admin/users/edit', $data);
    }

    public function user_store() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">User berhasil ditambahkan!</div>');
        redirect('admin/users');
    }

    public function user_update() {
        $this->session->set_flashdata('pesan', '<div class="alert alert-info">Data user berhasil diperbarui!</div>');
        redirect('admin/users');
    }

    public function user_delete($id) {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">User telah dihapus!</div>');
        redirect('admin/users');
    }

}