<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_m extends CI_Model
{
    /**
     * Mengambil data mahasiswa, digabung (JOIN) dengan data jurusan.
     */
    public function get($id = null)
    {
        $this->db->select('tbl_mahasiswa.*, tbl_jurusan.nama_jurusan');
        $this->db->from('tbl_mahasiswa');
        $this->db->join('tbl_jurusan', 'tbl_jurusan.kode_jurusan = tbl_mahasiswa.kode_jurusan');
        if ($id != null) {
            $this->db->where('tbl_mahasiswa.nirm', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    /**
     * Menambahkan data mahasiswa baru.
     */
    public function add($post)
    {
        $params = [
            'nirm' => $post['nirm'],
            'nama_mahasiswa' => $post['nama_mahasiswa'],
            'alamat' => $post['alamat'],
            'kota' => $post['kota'],
            'jenis_kelamin' => $post['jenis_kelamin'],
            'tempat_lahir' => $post['tempat_lahir'],
            'tanggal_lahir' => $post['tanggal_lahir'],
            'ipk_akhir' => $post['ipk_akhir'],
            'kode_jurusan' => $post['kode_jurusan'],
        ];
        $this->db->insert('tbl_mahasiswa', $params);
    }

    /**
     * Mengedit data mahasiswa.
     */
    public function edit($post)
    {
        $params = [
            'nirm' => $post['nirm'],
            'nama_mahasiswa' => $post['nama_mahasiswa'],
            'alamat' => $post['alamat'],
            'kota' => $post['kota'],
            'jenis_kelamin' => $post['jenis_kelamin'],
            'tempat_lahir' => $post['tempat_lahir'],
            'tanggal_lahir' => $post['tanggal_lahir'],
            'ipk_akhir' => $post['ipk_akhir'],
            'kode_jurusan' => $post['kode_jurusan'],
        ];
        $this->db->where('nirm', $post['nirm_lama']);
        $this->db->update('tbl_mahasiswa', $params);
    }

    /**
     * Menghapus data mahasiswa.
     */
    public function del($id)
    {
        $this->db->where('nirm', $id);
        $this->db->delete('tbl_mahasiswa');
    }

    /**
     * Aturan validasi untuk form mahasiswa.
     */
    public function validation_rules()
    {
        $post = $this->input->post(null, TRUE);

        $nirm_rule = 'required|max_length[20]';
        if ($post['page'] == 'add' || ($post['page'] == 'edit' && $post['nirm'] != $post['nirm_lama'])) {
             $nirm_rule .= '|is_unique[tbl_mahasiswa.nirm]';
        }

        return [
            ['field' => 'nirm', 'label' => 'NIRM', 'rules' => $nirm_rule],
            ['field' => 'nama_mahasiswa', 'label' => 'Nama Mahasiswa', 'rules' => 'required'],
            ['field' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'rules' => 'required'],
            ['field' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'rules' => 'required'],
            ['field' => 'ipk_akhir', 'label' => 'IPK Akhir', 'rules' => 'required|numeric'],
            ['field' => 'kode_jurusan', 'label' => 'Jurusan', 'rules' => 'required'],
            // Field opsional tidak perlu aturan 'required'
            ['field' => 'alamat', 'label' => 'Alamat', 'rules' => 'trim'],
            ['field' => 'kota', 'label' => 'Kota', 'rules' => 'trim'],
            ['field' => 'tempat_lahir', 'label' => 'Tempat Lahir', 'rules' => 'trim'],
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