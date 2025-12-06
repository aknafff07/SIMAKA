<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Matakuliah_m extends CI_Model
{
    /**
     * Mengambil data mata kuliah, digabung (JOIN) dengan data jurusan.
     */
    public function get($id = null)
    {
        $this->db->select('tbl_matakuliah.*, tbl_jurusan.nama_jurusan');
        $this->db->from('tbl_matakuliah');
        $this->db->join('tbl_jurusan', 'tbl_jurusan.kode_jurusan = tbl_matakuliah.kode_jurusan');
        if ($id != null) {
            $this->db->where('tbl_matakuliah.kode_matakuliah', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    /**
     * Menambahkan data mata kuliah baru.
     */
    public function add($post)
    {
        $params = [
            'kode_matakuliah' => $post['kode_matakuliah'],
            'nama_matakuliah' => $post['nama_matakuliah'],
            'semester'        => $post['semester'],
            'kode_jurusan'    => $post['kode_jurusan'],
        ];
        $this->db->insert('tbl_matakuliah', $params);
    }

    /**
     * Mengedit data mata kuliah.
     */
    public function edit($post)
    {
        $params = [
            'kode_matakuliah' => $post['kode_matakuliah'],
            'nama_matakuliah' => $post['nama_matakuliah'],
            'semester'        => $post['semester'],
            'kode_jurusan'    => $post['kode_jurusan'],
        ];
        $this->db->where('kode_matakuliah', $post['kode_matakuliah_lama']);
        $this->db->update('tbl_matakuliah', $params);
    }

    /**
     * Menghapus data mata kuliah.
     */
    public function del($id)
    {
        $this->db->where('kode_matakuliah', $id);
        $this->db->delete('tbl_matakuliah');
    }

    /**
     * Aturan validasi untuk form mata kuliah.
     */
    public function validation_rules()
    {
        $post = $this->input->post(null, TRUE);

        $kode_matakuliah_rule = 'required|max_length[10]';
        if ($post['page'] == 'add' || ($post['page'] == 'edit' && $post['kode_matakuliah'] != $post['kode_matakuliah_lama'])) {
             $kode_matakuliah_rule .= '|is_unique[tbl_matakuliah.kode_matakuliah]';
        }

        return [
            [
                'field' => 'kode_matakuliah',
                'label' => 'Kode Mata Kuliah',
                'rules' => $kode_matakuliah_rule
            ],
            [
                'field' => 'nama_matakuliah',
                'label' => 'Nama Mata Kuliah',
                'rules' => 'required|max_length[100]'
            ],
            [
                'field' => 'semester',
                'label' => 'Semester',
                'rules' => 'required|integer'
            ],
            [
                'field' => 'kode_jurusan',
                'label' => 'Jurusan',
                'rules' => 'required'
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