<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        // check_not_login(); // Helper untuk cek login
        // check_admin();     // Helper untuk cek peran admin
        $this->load->model('dosen_m'); // Ganti menjadi dosen_m
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['row'] = $this->dosen_m->get(); // Panggil model dosen_m
        // Arahkan ke view 'dosen/dosen_data'
        $this->template->load('template','dosen/dosen_data', $data);
    }

    public function add()
    {
        // Buat objek kosong untuk form tambah
        $dosen = new stdClass();
        $dosen->kode_dosen = null; // Sesuaikan dengan kolom tabel dosen
        $dosen->nama_dosen = null; // Sesuaikan dengan kolom tabel dosen

        $data = array(
            'page'  => 'add',
            'row'   => $dosen
        );
        // Arahkan ke view 'dosen/dosen_form'
        $this->template->load('template','dosen/dosen_form', $data);
    }

    public function edit($id)
    {
        $query = $this->dosen_m->get($id);

        if ($query->num_rows() > 0){
            $dosen = $query->row();
            $data = array(
                'page'  => 'edit',
                'row'   => $dosen
            );
            $this->template->load('template','dosen/dosen_form', $data);
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('dosen');
        }
    }

    public function process()
    {
        // Validasi form dulu (menggunakan fungsi validate dari model)
        if ($this->dosen_m->validate()) {
            $post = $this->input->post(null, TRUE);

            if(isset($_POST['add'])){
                $this->dosen_m->add($post);
            } else if(isset($_POST['edit'])){
                $this->dosen_m->edit($post);
            }

            if ($this->db->affected_rows() > 0){
                // Buat pesan yang akan dikirim
                $pesan = urlencode("Data Dosen berhasil disimpan"); 
                // Redirect ke halaman dosen dengan membawa parameter notifikasi
                redirect('dosen?notif=' . $pesan . '&type=success');
            } else {
                redirect('dosen');
            }
        } else {
            // Jika validasi gagal, kembali ke form tambah atau edit
            $page = $this->input->post('page');
            if($page == 'add') {
                $this->add();
            } else {
                $id = $this->input->post('kode_dosen_lama');
                $this->edit($id);
            }
        }
    }

    public function del($id)
    {
        $this->dosen_m->del($id);

        if ($this->db->affected_rows() > 0){
            // Buat pesan yang akan dikirim
                $pesan = urlencode("Data Dosen berhasil dihapus"); 
                // Redirect ke halaman dosen dengan membawa parameter notifikasi
                redirect('dosen?notif=' . $pesan . '&type=success');
        }
        redirect('dosen');
    }
}