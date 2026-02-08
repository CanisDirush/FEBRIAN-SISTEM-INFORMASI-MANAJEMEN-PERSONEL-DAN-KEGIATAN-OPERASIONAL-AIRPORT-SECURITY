
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Personel extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_personel");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_personel"]=$this->m_personel->get_all_personel();
		$x["sidebar"]="personel";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("personel/personel");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_personel"]=$this->m_personel->get_all_personel();
		$this->load->view("personel/cetak",$x);
	}


	public function lihat()
	{
		$x["data_personel"]=$this->m_personel->get_all_personel();
    $x["sidebar"]="personel2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("personel/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_personel"]=$this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND date() BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("personel/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_personel"]=$this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND personel.id_personel=".$id."")->row_array();
		$this->load->view("personel/cetak2",$x);
	}
	

		public function simpan_personel()
	{
				$data["id_grup"] = $this->input->post("id_grup");
				$data["id_jabatan"] = $this->input->post("id_jabatan");
				$data["nama_personel"] = $this->input->post("nama_personel");
				$data["tempat_lahir"] = $this->input->post("tempat_lahir");
				$data["tanggal_lahir"] = $this->input->post("tanggal_lahir");
				$data["no_hp"] = $this->input->post("no_hp");
				if (!empty($this->input->post("password"))) {
					$data["password"] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
				}
				
				
				
					$result = $this->m_personel->add_personel($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("personel"));
					}
	}



		public function update_personel()
	{
		$id = $this->input->post("id_personel"); 
		
				$data["id_grup"] = $this->input->post("id_grup");
				$data["id_jabatan"] = $this->input->post("id_jabatan");
				$data["nama_personel"] = $this->input->post("nama_personel");
				$data["tempat_lahir"] = $this->input->post("tempat_lahir");
				$data["tanggal_lahir"] = $this->input->post("tanggal_lahir");
				$data["no_hp"] = $this->input->post("no_hp");
				if (!empty($this->input->post("password"))) {
					$data["password"] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
				}
				
				
					$result = $this->m_personel->edit_personel($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("personel"));
					}
	}

	function hapus_personel(){
		$kode=$this->input->post("kode");
		$this->m_personel->hapus_personel($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("personel");
	}
}
			