
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Jadwal_dinas extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_jadwal_dinas");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_jadwal_dinas"]=$this->m_jadwal_dinas->get_all_jadwal_dinas();
		$x["sidebar"]="jadwal_dinas";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("jadwal_dinas/jadwal_dinas");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_jadwal_dinas"]=$this->m_jadwal_dinas->get_all_jadwal_dinas();
		$this->load->view("jadwal_dinas/cetak",$x);
	}


	public function lihat()
	{
		$x["data_jadwal_dinas"]=$this->m_jadwal_dinas->get_all_jadwal_dinas();
    $x["sidebar"]="jadwal_dinas2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("jadwal_dinas/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_jadwal_dinas"]=$this->db->query("SELECT * FROM personel,jadwal_dinas,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND jadwal_dinas.id_personel=personel.id_personel AND date(dari_jam) BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("jadwal_dinas/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_jadwal_dinas"]=$this->db->query("SELECT * FROM personel,jadwal_dinas,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND jadwal_dinas.id_personel=personel.id_personel AND jadwal_dinas.id_jadwal_dinas=".$id."")->row_array();
		$this->load->view("jadwal_dinas/cetak2",$x);
	}
	

		public function simpan_jadwal_dinas()
	{
			$data["id_personel"] = $this->input->post("id_personel");
				$data["dari_jam"] = $this->input->post("dari_jam");
				$data["sampai_jam"] = $this->input->post("sampai_jam");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_jadwal_dinas->add_jadwal_dinas($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("jadwal_dinas"));
					}
	}



		public function update_jadwal_dinas()
	{
		$id = $this->input->post("id_jadwal_dinas"); 
		
			$data["id_personel"] = $this->input->post("id_personel");
				$data["dari_jam"] = $this->input->post("dari_jam");
				$data["sampai_jam"] = $this->input->post("sampai_jam");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_jadwal_dinas->edit_jadwal_dinas($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("jadwal_dinas"));
					}
	}

	function hapus_jadwal_dinas(){
		$kode=$this->input->post("kode");
		$this->m_jadwal_dinas->hapus_jadwal_dinas($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("jadwal_dinas");
	}
}
			