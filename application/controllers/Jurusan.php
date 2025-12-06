<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurusan extends CI_Controller {

    // Langkah 2: Buat Constructor
    function __construct()
    {
        parent::__construct();
        // check_not_login(); // Kita asumsikan ini helper untuk cek login di template
        // check_admin();     // Kita asumsikan ini helper untuk cek peran admin
        $this->load->model('jurusan_m'); // Ganti 'departemen_m' menjadi 'jurusan_m'
        $this->load->library('form_validation');
    }

    // Langkah 3: Buat Fungsi index()
    public function index()
    {
        $data['row'] = $this->jurusan_m->get(); // Panggil model jurusan_m
        // 'jurusan/jurusan_data' adalah view yang akan kita buat nanti
        $this->template->load('template','jurusan/jurusan_data', $data);
    }

    // Langkah 4: Buat Fungsi add() dan edit()
    public function add()
    {
        // Fungsi ini hanya untuk menampilkan form tambah data
        $jurusan = new stdClass();
        $jurusan->kode_jurusan = null; // Sesuaikan dengan kolom tabel Anda
        $jurusan->nama_jurusan = null; // Sesuaikan dengan kolom tabel Anda

        $data = array(
            'page'  => 'add',
            'row'   => $jurusan
        );
        // 'jurusan/jurusan_form' adalah view form yang akan kita buat nanti
        $this->template->load('template','jurusan/jurusan_form', $data);
    }

    public function edit($id)
    {
        // Fungsi ini hanya untuk menampilkan form edit dengan data yang ada
        $query = $this->jurusan_m->get($id);

        if ($query->num_rows() > 0){
            $jurusan = $query->row();
            $data = array(
                'page'  => 'edit',
                'row'   => $jurusan
            );
            $this->template->load('template','jurusan/jurusan_form', $data);
        } else {
            // Jika data tidak ada, beri pesan error dan kembali ke halaman utama
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('jurusan');
        }
    }

    // Langkah 5: Buat Fungsi process()
    // Di dalam file application/controllers/Jurusan.php
    public function process()
    {
        // Validasi form dulu
        if ($this->jurusan_m->validate()) {
            // Ambil semua data yang di-POST dari form
            $post = $this->input->post(null, TRUE);

            // Cek apakah tombol 'add' atau 'edit' yang ditekan
            if(isset($_POST['add'])){
                $this->jurusan_m->add($post);
            } else if(isset($_POST['edit'])){
                $this->jurusan_m->edit($post);
            }

            if ($this->db->affected_rows() > 0){
                // Buat pesan yang akan dikirim
                $pesan = urlencode("Data Jurusan berhasil disimpan"); 
                // Redirect ke halaman jurusan dengan membawa parameter notifikasi
                redirect('jurusan?notif=' . $pesan . '&type=success');
            }
            redirect('jurusan');
        } else {
            // Jika validasi gagal, kembali ke form tambah atau edit
            $page = $this->input->post('page');
            if($page == 'add') {
                $this->add();
            } else {
                $id = $this->input->post('kode_jurusan_lama');
                $this->edit($id);
            }
        }
    }
    
    // Langkah 6: Buat Fungsi del()
    public function del($id)
    {
        $this->jurusan_m->del($id);

        if ($this->db->affected_rows() > 0){
            // Buat pesan yang akan dikirim
            $pesan = urlencode("Data jurusan berhasil dihapus"); 
            // Redirect ke halaman jurusan dengan membawa parameter notifikasi
            redirect('jurusan?notif=' . $pesan . '&type=success');
        }
        redirect('jurusan');
    }
}