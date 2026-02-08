
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Insiden extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_insiden");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_insiden"]=$this->m_insiden->get_all_insiden();
		$x["sidebar"]="insiden";
	    $this->load->view("header",$x);
	    $this->load->view("sidebar");
	    $this->load->view("insiden/insiden");
	    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_insiden"]=$this->m_insiden->get_all_insiden();
		$this->load->view("insiden/cetak",$x);
	}


	public function lihat()
	{
		$x["data_insiden"]=$this->m_insiden->get_all_insiden();
    $x["sidebar"]="insiden2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("insiden/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_insiden"]=$this->db->query("SELECT * FROM personel,insiden,grup,jabatan,jenis_insiden WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND insiden.id_personel=personel.id_personel AND insiden.id_jenis_insiden=jenis_insiden.id_jenis_insiden AND date(tanggal_jam) BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("insiden/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_insiden"]=$this->db->query("SELECT * FROM personel,insiden,grup,jabatan,jenis_insiden WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND insiden.id_personel=personel.id_personel AND insiden.id_jenis_insiden=jenis_insiden.id_jenis_insiden AND insiden.id_insiden=".$id."")->row_array();
		$this->load->view("insiden/cetak2",$x);
	}
	

		public function simpan_insiden()
	{	
				$config['upload_path'] = './assets/image/';
				$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx';
				$config['encrypt_name'] = TRUE;
				$config['max_size']    = 0;
				$this->upload->initialize($config);
				if(!empty($_FILES['file_upload']['name']))
				{
				if($this->upload->do_upload('file_upload'))
					{
							$gbr = $this->upload->data();
							$dok=$gbr['file_name'];
							

							$data["file_upload"] = $dok;



					}else{
						$this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
						redirect('insiden');
					}
				}


							$data["id_personel"] = $this->input->post("id_personel");
							$data["id_jenis_insiden"] = $this->input->post("id_jenis_insiden");
							$data["tanggal_jam"] = $this->input->post("tanggal_jam");
							$data["lokasi"] = $this->input->post("lokasi");
							$data["keterangan"] = $this->input->post("keterangan");
							$data["tindakan"] = $this->input->post("tindakan");
				
				
					$result = $this->m_insiden->add_insiden($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("insiden"));
					}
	}



		public function update_insiden()
	{
		$id = $this->input->post("id_insiden"); 
		
				$config['upload_path'] = './assets/image/';
				$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx';
				$config['encrypt_name'] = TRUE;
				$config['max_size']    = 0;
				$this->upload->initialize($config);
				if(!empty($_FILES['file_upload']['name']))
				{
				if($this->upload->do_upload('file_upload'))
					{
							$gbr = $this->upload->data();
							$dok=$gbr['file_name'];
							

							$data["file_upload"] = $dok;



					}else{
						$this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
						redirect('insiden');
					}
				}


							$data["id_personel"] = $this->input->post("id_personel");
							$data["id_jenis_insiden"] = $this->input->post("id_jenis_insiden");
							$data["tanggal_jam"] = $this->input->post("tanggal_jam");
							$data["lokasi"] = $this->input->post("lokasi");
							$data["keterangan"] = $this->input->post("keterangan");
							$data["tindakan"] = $this->input->post("tindakan");
				
				
					$result = $this->m_insiden->edit_insiden($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("insiden"));
					}
	}

	function hapus_insiden(){
		$kode=$this->input->post("kode");
		$this->m_insiden->hapus_insiden($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("insiden");
	}
}
			