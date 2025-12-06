<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MataKuliah extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('matakuliah_m'); // Load model utama
        // Kita akan load 'jurusan_m' di fungsi yg butuh saja
    }

    public function index()
    {
        $data['row'] = $this->matakuliah_m->get();
        // Nanti kita akan modifikasi fungsi get() ini dengan JOIN
        $this->template->load('template', 'matakuliah/matakuliah_data', $data);
    }

    public function add()
    {
        // Buat objek kosong untuk diisi di form
        $matakuliah = new stdClass();
        $matakuliah->kode_matakuliah = null;
        $matakuliah->nama_matakuliah = null;
        $matakuliah->semester = null;
        $matakuliah->kode_jurusan = null;

        // !! BAGIAN BARU: Ambil data jurusan untuk dropdown !!
        $this->load->model('jurusan_m');
        $query_jurusan = $this->jurusan_m->get();

        $data = array(
            'page'      => 'add',
            'row'       => $matakuliah,
            'jurusan'   => $query_jurusan // Kirim data jurusan ke view
        );
        $this->template->load('template', 'matakuliah/matakuliah_form', $data);
    }

    public function edit($id)
    {
        $query = $this->matakuliah_m->get($id);

        if ($query->num_rows() > 0) {
            $matakuliah = $query->row();

            // !! BAGIAN BARU (SAMA SEPERTI ADD): Ambil data jurusan untuk dropdown !!
            $this->load->model('jurusan_m');
            $query_jurusan = $this->jurusan_m->get();

            $data = array(
                'page'      => 'edit',
                'row'       => $matakuliah,
                'jurusan'   => $query_jurusan // Kirim data jurusan ke view
            );
            $this->template->load('template', 'matakuliah/matakuliah_form', $data);
        } else {
            $this->session->set_flashdata('error', 'Data tidak ditemukan');
            redirect('matakuliah');
        }
    }

    public function process()
    {
        // Strukturnya sama persis, hanya nama field yang disesuaikan di model
        if ($this->matakuliah_m->validate()) {
            $post = $this->input->post(null, TRUE);

            if (isset($_POST['add'])) {
                $this->matakuliah_m->add($post);
            } else if (isset($_POST['edit'])) {
                $this->matakuliah_m->edit($post);
            }

            if ($this->db->affected_rows() > 0) {
                // Buat pesan yang akan dikirim
                $pesan = urlencode("Data mata kuliah berhasil disimpan");
                // Redirect ke halaman mata kuliah dengan membawa parameter notifikasi
                redirect('matakuliah?notif=' . $pesan . '&type=success');
            }
            redirect('matakuliah');
        } else {
            $page = $this->input->post('page');
            if ($page == 'add') {
                $this->add();
            } else {
                $id = $this->input->post('kode_matakuliah_lama');
                $this->edit($id);
            }
        }
    }

    public function del($id)
    {
        $this->matakuliah_m->del($id);

        if ($this->db->affected_rows() > 0) {
            // Buat pesan yang akan dikirim
            $pesan = urlencode("Data mata kuliah berhasil dihapus");
            // Redirect ke halaman mata kuliah dengan membawa parameter notifikasi
            redirect('matakuliah?notif=' . $pesan . '&type=success');
        }
        redirect('matakuliah');
    }
}
