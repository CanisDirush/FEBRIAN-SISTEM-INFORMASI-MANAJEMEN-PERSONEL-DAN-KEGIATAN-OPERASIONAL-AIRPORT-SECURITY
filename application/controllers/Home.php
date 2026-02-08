<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	function __construct(){
		parent::__construct();
		
		$this->load->model("m_masyarakat");
		$this->load->model("m_pengajuan_bantuan");
		$this->load->model("m_penilaian_masyarakat");
	}


	public function index()
	{
		$this->load->view('depan/header');
		$this->load->view('depan/home');
		$this->load->view('depan/footer');
	}

	public function daftar()
	{
		$this->load->view('depan/header');
		$this->load->view('depan/daftar');
		$this->load->view('depan/footer');
	}
	
	public function pengajuan_bantuan()
	{
		$this->load->view('depan/header');
		$this->load->view('depan/pengajuan_bantuan');
		$this->load->view('depan/footer');
	}
	
	public function penilaian_masyarakat()
	{
		$this->load->view('depan/header');
		$this->load->view('depan/penilaian_masyarakat');
		$this->load->view('depan/footer');
	}
	
	public function pengajuan_bantuan2()
	{
				$data["id_masyarakat"] = $this->input->post("id_masyarakat");
				$data["id_bidang"] = $this->input->post("id_bidang");
				$data["tanggal_pengajuan"] = $this->input->post("tanggal_pengajuan");
				$data["uraian_pengajuan"] = $this->input->post("uraian_pengajuan");
				$data["status_pengajuan"] = $this->input->post("status_pengajuan");
				$data["status_survey"] = $this->input->post("status_survey");
				$data["judul"] = $this->input->post("judul");


					$config['upload_path'] = './assets/image/';
			        $config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx|rar|zip';
			        $config['encrypt_name'] = TRUE;
			        $config['max_size']    = 0;
			        $this->upload->initialize($config);
			        if(!empty($_FILES['file_proposal_pengajuan']['name']))
			        {
			        if($this->upload->do_upload('file_proposal_pengajuan'))
			            {
								$gbr = $this->upload->data();
			                    $dok=$gbr['file_name'];

			                    $data["file_proposal_pengajuan"] = $dok;
			                    
			                    

			            }else{
			                $this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
			                redirect('pengajuan_bantuan');
			            }
			        }

			    $result = $this->m_pengajuan_bantuan->add_pengajuan_bantuan($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("home/pengajuan_bantuan"));
					}
	}
	
	public function penilaian_masyarakat2()
	{
				$data["id_masyarakat"] = $this->input->post("id_masyarakat");
				$data["tanggal_penilaian"] = $this->input->post("tanggal_penilaian");
				$data["kejelasan_dan_keterbukaan"] = $this->input->post("kejelasan_dan_keterbukaan");
				$data["kecepatan_pelayanan"] = $this->input->post("kecepatan_pelayanan");
				$data["kesopanan"] = $this->input->post("kesopanan");
				$data["kualitas_layanan"] = $this->input->post("kualitas_layanan");
				$data["kemudahan_prosedur"] = $this->input->post("kemudahan_prosedur");
				$data["kenyamanan_fasilitas"] = $this->input->post("kenyamanan_fasilitas");
				$data["waktu_tunggu"] = $this->input->post("waktu_tunggu");
				
				
					$result = $this->m_penilaian_masyarakat->add_penilaian_masyarakat($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("home/penilaian_masyarakat"));
					}
	}

	public function daftar2()
	{


				$nik = $this->input->post("nik");

				$dt_nik=$this->db->query("SELECT * FROM masyarakat where nik='$nik'")->num_rows();
				if ($dt_nik>=1) {
					$this->session->set_flashdata("gglll", "Record is Added Successfully!");
						 redirect('home/daftar');
				}
				$data["nik"] = $this->input->post("nik");
				$data["nama"] = $this->input->post("nama");
				$data["tempat_lahir"] = $this->input->post("tempat_lahir");
				$data["tanggal_lahir"] = $this->input->post("tanggal_lahir");
				$data["alamat"] = $this->input->post("alamat");
				$data["id_kecamatan"] = $this->input->post("id_kecamatan");
				$data["jenis_kelamin"] = $this->input->post("jenis_kelamin");
				$data["pekerjaan"] = $this->input->post("pekerjaan");
				$data["no_hp"] = $this->input->post("no_hp");
				$data["pendapatan"] = $this->input->post("pendapatan");
				$data["status_rumah"] = $this->input->post("status_rumah");
				$data["jumlah_tanggungan"] = $this->input->post("jumlah_tanggungan");
				$data["penyakit_kronis"] = $this->input->post("penyakit_kronis");
				$data["bpjs"] = $this->input->post("bpjs");
				$data["pendidikan"] = $this->input->post("pendidikan");


				if (!empty($this->input->post('password'))) {
					$data["password"] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
				}


					$config['upload_path'] = './assets/image/';
			        $config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx|rar|zip';
			        $config['encrypt_name'] = TRUE;
			        $config['max_size']    = 0;
			        $this->upload->initialize($config);
			        if(!empty($_FILES['file_ktp']['name']))
			        {
			        if($this->upload->do_upload('file_ktp'))
			            {
								$gbr = $this->upload->data();
			                    $dok=$gbr['file_name'];

			                    $data["file_ktp"] = $dok;
			                    
			                    

			            }else{
			                $this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
			                redirect('masyarakat');
			            }
			        }


					$config['upload_path'] = './assets/image/';
			        $config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx|rar|zip';
			        $config['encrypt_name'] = TRUE;
			        $config['max_size']    = 0;
			        $this->upload->initialize($config);
			        if(!empty($_FILES['file_kk']['name']))
			        {
			        if($this->upload->do_upload('file_kk'))
			            {
								$gbr = $this->upload->data();
			                    $dok=$gbr['file_name'];

			                    $data["file_kk"] = $dok;
			                    
			                    

			            }else{
			                $this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
			                redirect('home/daftar');
			            }
			        }

			        $result = $this->m_masyarakat->add_masyarakat($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						 redirect('home/daftar');
					}
	}

	
}
