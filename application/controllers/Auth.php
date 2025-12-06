<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function login()
	{
		check_already_login();
		$this->load->view('login');
	}

	public function process()
	{
		$post = $this->input->post(null,TRUE);
		
		if (isset($post['login']))
		{
			$this->load->model('user_m');
			$query = $this->user_m->login($post);
			if ($query->num_rows()>0){
				$row = $query->row();
				// 'level' dihapus dari data session
				$params = array(
					'userid'=> $row->user_id
					// 'level'=> $row->level	// <-- BARIS INI DIHAPUS
				);
				$this->session->set_userdata($params);
				echo "<script>
					alert('Selamat, login berhasil');
					window.location='".site_url('dashboard')."';
				</script>";
			}	
			else
			{
				echo "<script>
					alert('Maaf login gagal, username/password anda salah');
					window.location='".site_url('auth/login')."';
				</script>";
			}
		}
	}

	public function logout()
	{
		// 'level' dihapus dari parameter session yang akan di-unset
		$params = array('userid');
		$this->session->unset_userdata($params);
		redirect('auth/login');
	}
}