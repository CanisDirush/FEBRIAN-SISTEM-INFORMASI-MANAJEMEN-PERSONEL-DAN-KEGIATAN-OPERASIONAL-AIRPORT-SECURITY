
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Jenis_insiden extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_jenis_insiden");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_jenis_insiden"]=$this->m_jenis_insiden->get_all_jenis_insiden();
		$x["sidebar"]="jenis_insiden";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("jenis_insiden/jenis_insiden");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_jenis_insiden"]=$this->m_jenis_insiden->get_all_jenis_insiden();
		$this->load->view("jenis_insiden/cetak",$x);
	}


	public function lihat()
	{
		$x["data_jenis_insiden"]=$this->m_jenis_insiden->get_all_jenis_insiden();
    $x["sidebar"]="jenis_insiden2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("jenis_insiden/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_jenis_insiden"]=$this->db->query("SELECT * FROM jenis_insiden WHERE date() BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("jenis_insiden/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_jenis_insiden"]=$this->db->query("SELECT * FROM jenis_insiden WHERE jenis_insiden.id_jenis_insiden=".$id."")->row_array();
		$this->load->view("jenis_insiden/cetak2",$x);
	}
	

		public function simpan_jenis_insiden()
	{
			$data["nama_jenis_insiden"] = $this->input->post("nama_jenis_insiden");
				
				
					$result = $this->m_jenis_insiden->add_jenis_insiden($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("jenis_insiden"));
					}
	}



		public function update_jenis_insiden()
	{
		$id = $this->input->post("id_jenis_insiden"); 
		
			$data["nama_jenis_insiden"] = $this->input->post("nama_jenis_insiden");
				
				
					$result = $this->m_jenis_insiden->edit_jenis_insiden($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("jenis_insiden"));
					}
	}

	function hapus_jenis_insiden(){
		$kode=$this->input->post("kode");
		$this->m_jenis_insiden->hapus_jenis_insiden($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("jenis_insiden");
	}
}
			