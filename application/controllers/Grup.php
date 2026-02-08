
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Grup extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_grup");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_grup"]=$this->m_grup->get_all_grup();
		$x["sidebar"]="grup";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("grup/grup");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_grup"]=$this->m_grup->get_all_grup();
		$this->load->view("grup/cetak",$x);
	}


	public function lihat()
	{
		$x["data_grup"]=$this->m_grup->get_all_grup();
    $x["sidebar"]="grup2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("grup/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_grup"]=$this->db->query("SELECT * FROM grup WHERE date() BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("grup/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_grup"]=$this->db->query("SELECT * FROM grup WHERE grup.id_grup=".$id."")->row_array();
		$this->load->view("grup/cetak2",$x);
	}
	

		public function simpan_grup()
	{
			$data["nama_grup"] = $this->input->post("nama_grup");
				
				
					$result = $this->m_grup->add_grup($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("grup"));
					}
	}



		public function update_grup()
	{
		$id = $this->input->post("id_grup"); 
		
			$data["nama_grup"] = $this->input->post("nama_grup");
				
				
					$result = $this->m_grup->edit_grup($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("grup"));
					}
	}

	function hapus_grup(){
		$kode=$this->input->post("kode");
		$this->m_grup->hapus_grup($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("grup");
	}
}
			