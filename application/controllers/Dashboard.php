<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function index()
	{
		check_not_login();
		$data['jml_mahasiswa'] = $this->db->count_all('tbl_mahasiswa');
		$data['jml_dosen'] = $this->db->count_all('tbl_dosen');
		$data['jml_matakuliah'] = $this->db->count_all('tbl_matakuliah');
		$data['jml_jurusan'] = $this->db->count_all('tbl_jurusan');

		// Baris ini akan mengirim semua data jumlah di atas ke view
		$this->template->load('template','dashboard', $data);
	}
}
