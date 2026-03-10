<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index() {
        if ($this->session->userdata('role')) {
            $this->_redirect_by_role($this->session->userdata('role'));
        }
        $this->load->view('auth/login');
    }

    public function proses_login() {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        if ($email == 'admin@gmail.com' && $password == 'admin123') {
            $data = [
                'user_id' => 1,
                'role'    => 'admin',
                'name'    => 'Administrator USK'
            ];
            $this->session->set_userdata($data);
            $this->_redirect_by_role('admin');
        } 
        elseif ($email == 'petugas@gmail.com' && $password == 'petugas123') {
            $data = [
                'user_id' => 2,
                'role'    => 'petugas',
                'name'    => 'Adelina (Petugas)'
            ];
            $this->session->set_userdata($data);
            $this->_redirect_by_role('petugas');
        } 
        elseif ($email == 'manajer@gmail.com' && $password == 'manajer123') {
            $data = [
                'user_id' => 3,
                'role'    => 'manajer',
                'name'    => 'Bapak Manajer'
            ];
            $this->session->set_userdata($data);
            $this->_redirect_by_role('manajer');
        } 
        else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Login Gagal! Akun tidak ditemukan.</div>');
            redirect('auth');
        }
    }

    private function _redirect_by_role($role) {
        if ($role == 'admin') redirect('admin');
        elseif ($role == 'manajer') redirect('manajer');
        else redirect('petugas');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}