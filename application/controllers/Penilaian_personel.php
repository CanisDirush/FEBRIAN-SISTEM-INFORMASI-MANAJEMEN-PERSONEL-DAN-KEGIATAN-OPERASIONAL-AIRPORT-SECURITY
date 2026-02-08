
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Penilaian_personel extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_penilaian_personel");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_penilaian_personel"]=$this->m_penilaian_personel->get_all_penilaian_personel();
		$x["sidebar"]="penilaian_personel";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("penilaian_personel/penilaian_personel");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_penilaian_personel"]=$this->m_penilaian_personel->get_all_penilaian_personel();
		$this->load->view("penilaian_personel/cetak",$x);
	}


	public function lihat()
	{
		$x["data_penilaian_personel"]=$this->m_penilaian_personel->get_all_penilaian_personel();
    $x["sidebar"]="penilaian_personel2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("penilaian_personel/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_penilaian_personel"]=$this->db->query("SELECT * FROM personel,penilaian_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND penilaian_personel.id_personel=personel.id_personel AND date(tanggal_penilaian) BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("penilaian_personel/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_penilaian_personel"]=$this->db->query("SELECT * FROM personel,penilaian_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND penilaian_personel.id_personel=personel.id_personel AND penilaian_personel.id_penilaian_personel=".$id."")->row_array();
		$this->load->view("penilaian_personel/cetak2",$x);
	}
	

		public function simpan_penilaian_personel()
	{
			$data["id_personel"] = $this->input->post("id_personel");
				$data["tahun"] = $this->input->post("tahun");
				$data["tanggal_penilaian"] = $this->input->post("tanggal_penilaian");
				$data["disiplin"] = $this->input->post("disiplin");
				$data["kepatuhan_sop"] = $this->input->post("kepatuhan_sop");
				$data["kinerja"] = $this->input->post("kinerja");
				$data["kerapian"] = $this->input->post("kerapian");
				$data["etika"] = $this->input->post("etika");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_penilaian_personel->add_penilaian_personel($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("penilaian_personel"));
					}
	}



		public function update_penilaian_personel()
	{
		$id = $this->input->post("id_penilaian_personel"); 
		
			$data["id_personel"] = $this->input->post("id_personel");
				$data["tahun"] = $this->input->post("tahun");
				$data["tanggal_penilaian"] = $this->input->post("tanggal_penilaian");
				$data["disiplin"] = $this->input->post("disiplin");
				$data["kepatuhan_sop"] = $this->input->post("kepatuhan_sop");
				$data["kinerja"] = $this->input->post("kinerja");
				$data["kerapian"] = $this->input->post("kerapian");
				$data["etika"] = $this->input->post("etika");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_penilaian_personel->edit_penilaian_personel($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("penilaian_personel"));
					}
	}

	function hapus_penilaian_personel(){
		$kode=$this->input->post("kode");
		$this->m_penilaian_personel->hapus_penilaian_personel($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("penilaian_personel");
	}
}
			