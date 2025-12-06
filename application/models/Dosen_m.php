<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_m extends CI_Model
{
    /**
     * Mengambil data dosen dari database.
     */
    public function get($id = null)
    {
        $this->db->from('tbl_dosen'); // Ganti nama tabel
        if ($id != null) {
            $this->db->where('kode_dosen', $id); // Ganti nama primary key
        }
        $query = $this->db->get();
        return $query;
    }

    /**
     * Menambahkan data dosen baru ke database.
     */
    public function add($post)
    {
        $params = [
            // Sesuaikan dengan 'name' di form dan kolom di tabel
            'kode_dosen' => $post['kode_dosen'],
            'nama_dosen' => $post['nama_dosen'],
        ];
        $this->db->insert('tbl_dosen', $params); // Ganti nama tabel
    }

    /**
     * Mengedit data dosen yang sudah ada.
     */
    public function edit($post)
    {
        $params = [
            'kode_dosen' => $post['kode_dosen'],
            'nama_dosen' => $post['nama_dosen'],
        ];
        // Gunakan 'kode_dosen_lama' dari hidden input di form
        $this->db->where('kode_dosen', $post['kode_dosen_lama']);
        $this->db->update('tbl_dosen', $params); // Ganti nama tabel
    }

    /**
     * Menghapus data dosen berdasarkan ID.
     */
    public function del($id)
    {
        $this->db->where('kode_dosen', $id); // Ganti nama primary key
        $this->db->delete('tbl_dosen'); // Ganti nama tabel
    }

    /**
     * Aturan validasi untuk form dosen.
     */
    public function validation_rules()
    {
        $post = $this->input->post(null, TRUE);

        // Aturan untuk 'kode_dosen'
        $kode_dosen_rule = 'required|max_length[10]';
        // Aturan is_unique hanya berlaku saat tambah data, atau saat kode diubah
        if ($post['page'] == 'add' || ($post['page'] == 'edit' && $post['kode_dosen'] != $post['kode_dosen_lama'])) {
             $kode_dosen_rule .= '|is_unique[tbl_dosen.kode_dosen]';
        }

        return [
            [
                'field' => 'kode_dosen',
                'label' => 'Kode Dosen',
                'rules' => $kode_dosen_rule
            ],
            [
                'field' => 'nama_dosen',
                'label' => 'Nama Dosen',
                'rules' => 'required|max_length[100]'
            ]
        ];
    }

    /**
     * Menjalankan proses validasi.
     */
    public function validate()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<span class="help-block">', '</span>');
        $this->form_validation->set_rules($this->validation_rules());
        return $this->form_validation->run();
    }
}