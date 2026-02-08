
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Pelatihan_personel extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_pelatihan_personel");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_pelatihan_personel"]=$this->m_pelatihan_personel->get_all_pelatihan_personel();
		$x["sidebar"]="pelatihan_personel";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("pelatihan_personel/pelatihan_personel");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_pelatihan_personel"]=$this->m_pelatihan_personel->get_all_pelatihan_personel();
		$this->load->view("pelatihan_personel/cetak",$x);
	}


	public function lihat()
	{
		$x["data_pelatihan_personel"]=$this->m_pelatihan_personel->get_all_pelatihan_personel();
    $x["sidebar"]="pelatihan_personel2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("pelatihan_personel/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_pelatihan_personel"]=$this->db->query("SELECT * FROM personel,pelatihan_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND pelatihan_personel.id_personel=personel.id_personel AND date(tanggal_pelatihan) BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("pelatihan_personel/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_pelatihan_personel"]=$this->db->query("SELECT * FROM personel,pelatihan_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND pelatihan_personel.id_personel=personel.id_personel AND pelatihan_personel.id_pelatihan_personel=".$id."")->row_array();
		$this->load->view("pelatihan_personel/cetak2",$x);
	}
	

		public function simpan_pelatihan_personel()
	{
				$config['upload_path'] = './assets/image/';
				$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx';
				$config['encrypt_name'] = TRUE;
				$config['max_size']    = 0;
				$this->upload->initialize($config);
				if(!empty($_FILES['file_bukti']['name']))
				{
				if($this->upload->do_upload('file_bukti'))
					{
							$gbr = $this->upload->data();
							$dok=$gbr['file_name'];
							

							$data["file_bukti"] = $dok;



					}else{
						$this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
						redirect('insiden');
					}
				}


				$data["id_personel"] = $this->input->post("id_personel");
				$data["tanggal_pelatihan"] = $this->input->post("tanggal_pelatihan");
				$data["nama_pelatihan"] = $this->input->post("nama_pelatihan");
				$data["penyelenggara"] = $this->input->post("penyelenggara");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_pelatihan_personel->add_pelatihan_personel($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("pelatihan_personel"));
					}
	}



		public function update_pelatihan_personel()
	{
		$id = $this->input->post("id_pelatihan_personel"); 
		
				$config['upload_path'] = './assets/image/';
				$config['allowed_types'] = 'jpg|png|jpeg|pdf|doc|docx';
				$config['encrypt_name'] = TRUE;
				$config['max_size']    = 0;
				$this->upload->initialize($config);
				if(!empty($_FILES['file_bukti']['name']))
				{
				if($this->upload->do_upload('file_bukti'))
					{
							$gbr = $this->upload->data();
							$dok=$gbr['file_name'];
							

							$data["file_bukti"] = $dok;



					}else{
						$this->session->set_flashdata('gagal_up', 'Record is Added Successfully!');
						redirect('insiden');
					}
				}


				$data["id_personel"] = $this->input->post("id_personel");
				$data["tanggal_pelatihan"] = $this->input->post("tanggal_pelatihan");
				$data["nama_pelatihan"] = $this->input->post("nama_pelatihan");
				$data["penyelenggara"] = $this->input->post("penyelenggara");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_pelatihan_personel->edit_pelatihan_personel($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("pelatihan_personel"));
					}
	}

	function hapus_pelatihan_personel(){
		$kode=$this->input->post("kode");
		$this->m_pelatihan_personel->hapus_pelatihan_personel($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("pelatihan_personel");
	}
}
			