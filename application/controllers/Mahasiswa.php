<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('mahasiswa_m'); // Load model utama
    }

    public function index()
    {
        $data['row'] = $this->mahasiswa_m->get();
        $this->template->load('template','mahasiswa/mahasiswa_data', $data);
    }

    public function add()
    {
        // Siapkan objek kosong dengan semua field mahasiswa
        $mahasiswa = new stdClass();
        $mahasiswa->nirm = null;
        $mahasiswa->nama_mahasiswa = null;
        $mahasiswa->alamat = null;
        $mahasiswa->kota = null;
        $mahasiswa->jenis_kelamin = null;
        $mahasiswa->tempat_lahir = null;
        $mahasiswa->tanggal_lahir = null;
        $mahasiswa->ipk_akhir = null;
        $mahasiswa->kode_jurusan = null;

        // Ambil data jurusan untuk dropdown (sama seperti di Mata Kuliah)
        $this->load->model('jurusan_m');
        $query_jurusan = $this->jurusan_m->get();

        $data = array(
            'page'      => 'add',
            'row'       => $mahasiswa,
            'jurusan'   => $query_jurusan
        );
        $this->template->load('template','mahasiswa/mahasiswa_form', $data);
    }

    public function edit($id) // $id di sini adalah NIRM
    {
        $query = $this->mahasiswa_m->get($id);

        if ($query->num_rows() > 0){
            $mahasiswa = $query->row();
            
            // Ambil data jurusan untuk dropdown
            $this->load->model('jurusan_m');
            $query_jurusan = $this->jurusan_m->get();

            $data = array(
                'page'      => 'edit',
                'row'       => $mahasiswa,
                'jurusan'   => $query_jurusan
            );
            $this->template->load('template','mahasiswa/mahasiswa_form', $data);
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('mahasiswa');
        }
    }

    public function detail($id) // $id di sini adalah NIRM
    {
        // Logikanya sama persis dengan fungsi edit
        $query = $this->mahasiswa_m->get($id);

        if ($query->num_rows() > 0) {
            $mahasiswa = $query->row();
            $data = array(
                'row' => $mahasiswa
            );
            // Perbedaannya hanya di sini: kita memuat view baru 'mahasiswa_detail'
            $this->template->load('template','mahasiswa/mahasiswa_detail', $data);
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('mahasiswa');
        }
    }

    public function process()
    {
        if ($this->mahasiswa_m->validate()) {
            $post = $this->input->post(null, TRUE);

            if(isset($_POST['add'])){
                $this->mahasiswa_m->add($post);
            } else if(isset($_POST['edit'])){
                $this->mahasiswa_m->edit($post);
            }

            if ($this->db->affected_rows() > 0){
                // Buat pesan yang akan dikirim
                $pesan = urlencode("Data mahasiswa berhasil disimpan"); 
                // Redirect ke halaman mahasiswa dengan membawa parameter notifikasi
                redirect('mahasiswa?notif=' . $pesan . '&type=success');
            }
            redirect('mahasiswa');
        } else {
            $page = $this->input->post('page');
            if($page == 'add') {
                $this->add();
            } else {
                $id = $this->input->post('nirm_lama'); // Primary key-nya adalah nirm
                $this->edit($id);
            }
        }
    }

    public function del($id) // $id di sini adalah NIRM
    {
        $this->mahasiswa_m->del($id);

        if ($this->db->affected_rows() > 0){
            // Buat pesan yang akan dikirim
            $pesan = urlencode("Data mahasiswa berhasil dihapus"); 
            // Redirect ke halaman mahasiswa dengan membawa parameter notifikasi
            redirect('mahasiswa?notif=' . $pesan . '&type=success');
        }
        redirect('mahasiswa');
    }
}