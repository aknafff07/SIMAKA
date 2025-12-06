<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Jurusan_m extends CI_Model
{
    /**
     * Fungsi ini mengambil data jurusan dari database.
     * Bisa mengambil semua data atau satu data berdasarkan ID.
     */
    public function get($id = null)
    {
        // Mengambil data dari tabel 'tbl_jurusan'
        $this->db->from('tbl_jurusan');
        if ($id != null) {
            // Jika ada ID, cari berdasarkan 'kode_jurusan'
            $this->db->where('kode_jurusan', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    /**
     * Fungsi ini menambahkan data jurusan baru ke database.
     * Data diambil dari parameter $post yang dikirim controller.
     */
    public function add($post)
    {
        // Menyiapkan data yang akan dimasukkan dalam format array
        // Kunci array (misal 'kode_jurusan') harus sama dengan nama kolom di tabel
        // Nilai array (misal $post['kode_jurusan']) harus sama dengan 'name' di input form
        $params = [
            'kode_jurusan' => $post['kode_jurusan'],
            'nama_jurusan' => $post['nama_jurusan'],
        ];
        // Memasukkan data ke tabel 'tbl_jurusan'
        $this->db->insert('tbl_jurusan', $params);
    }

    /**
     * Fungsi ini mengedit data jurusan yang sudah ada di database.
     */
    public function edit($post)
    {
        // Menyiapkan data yang akan diupdate
        $params = [
            'kode_jurusan' => $post['kode_jurusan'],
            'nama_jurusan' => $post['nama_jurusan'],
        ];
        // klausa WHERE untuk menentukan baris mana yang akan diupdate
        $this->db->where('kode_jurusan', $post['kode_jurusan_lama']); // 'kode_jurusan_lama' adalah hidden input di form edit
        // Mengupdate data di tabel 'tbl_jurusan'
        $this->db->update('tbl_jurusan', $params);
    }

    /**
     * Fungsi ini menghapus data jurusan dari database berdasarkan ID.
     */
    public function del($id)
    {
        $this->db->where('kode_jurusan', $id);
        $this->db->delete('tbl_jurusan');
    }

    /**
     * Validasi form dipindahkan ke sini agar model bertanggung jawab
     * penuh atas datanya.
     */
    public function validation_rules()
    {
        // Ambil inputan dari form
        $post = $this->input->post(null, TRUE);

        // Aturan untuk 'kode_jurusan'
        $kode_jurusan_rule = 'required|max_length[10]';
        // Aturan is_unique hanya berlaku saat tambah data, atau saat kode diubah waktu edit
        if ($post['page'] == 'add' || ($post['page'] == 'edit' && $post['kode_jurusan'] != $post['kode_jurusan_lama'])) {
             $kode_jurusan_rule .= '|is_unique[tbl_jurusan.kode_jurusan]';
        }

        return [
            [
                'field' => 'kode_jurusan',
                'label' => 'Kode Jurusan',
                'rules' => $kode_jurusan_rule
            ],
            [
                'field' => 'nama_jurusan',
                'label' => 'Nama Jurusan',
                'rules' => 'required|max_length[100]'
            ]
        ];
    }

    public function validate()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters('<span class="help-block">', '</span>');
        $this->form_validation->set_rules($this->validation_rules());
        return $this->form_validation->run();
    }
}