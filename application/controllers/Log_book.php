
<?php
defined("BASEPATH") OR exit("No direct script access allowed");

class Log_book extends CI_Controller {

		function __construct(){
		parent::__construct();
		if($this->session->userdata("status2") != "loggg"){
			redirect(base_url("login"));
		}
		$this->load->model("m_log_book");
		$this->load->library("upload");
		$this->load->model("m_data");
	}

	public function index()
	{
		$x["data_log_book"]=$this->m_log_book->get_all_log_book();
		$x["sidebar"]="log_book";
    $this->load->view("header",$x);
    $this->load->view("sidebar");
    $this->load->view("log_book/log_book");
    $this->load->view("footer");
	}


	public function cetak()
	{
		$x["data_log_book"]=$this->m_log_book->get_all_log_book();
		$this->load->view("log_book/cetak",$x);
	}


	public function lihat()
	{
		$x["data_log_book"]=$this->m_log_book->get_all_log_book();
    $x["sidebar"]="log_book2";
		$this->load->view("header",$x);
    $this->load->view("sidebar");
		$this->load->view("log_book/lihat");
		$this->load->view("footer");
	}

	public function filter()
	{	
		$tgl1=$this->input->post("tgl1");
		$tgl2=$this->input->post("tgl2");
		$x["tgl1"]=$this->input->post("tgl1");
		$x["tgl2"]=$this->input->post("tgl2");
		$x["data_log_book"]=$this->db->query("SELECT * FROM personel,log_book,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND log_book.id_personel=personel.id_personel AND date(tanggal) BETWEEN date('$tgl1') AND date('$tgl2')");
		$this->load->view("log_book/cetak_filter",$x);
	}

	public function cetak2($id)
	{	
		$x["data_log_book"]=$this->db->query("SELECT * FROM personel,log_book,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND log_book.id_personel=personel.id_personel AND log_book.id_log_book=".$id."")->row_array();
		$this->load->view("log_book/cetak2",$x);
	}
	

		public function simpan_log_book()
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
				$data["tanggal"] = $this->input->post("tanggal");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_log_book->add_log_book($data);
					if($result){
						$this->session->set_flashdata("berhasil_simpan", "Record is Added Successfully!");
						redirect(base_url("log_book"));
					}
	}



		public function update_log_book()
	{
		$id = $this->input->post("id_log_book"); 
		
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
				$data["tanggal"] = $this->input->post("tanggal");
				$data["keterangan"] = $this->input->post("keterangan");
				
				
					$result = $this->m_log_book->edit_log_book($data,$id);
					if($result){
						$this->session->set_flashdata("berhasil_edit", "Record is Added Successfully!");
						redirect(base_url("log_book"));
					}
	}

	function hapus_log_book(){
		$kode=$this->input->post("kode");
		$this->m_log_book->hapus_log_book($kode);
		echo $this->session->set_flashdata("berhasil_hapus","berhasil_hapus");
		redirect("log_book");
	}
}
			