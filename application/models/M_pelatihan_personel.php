
<?php
class M_pelatihan_personel extends CI_Model{

		function get_all_pelatihan_personel(){
			if ($this->session->userdata('level')=="Personel") {
				$id_personel=$this->session->userdata('id_pengguna2');
				$hsl=$this->db->query("SELECT * FROM personel,pelatihan_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND pelatihan_personel.id_personel=personel.id_personel AND pelatihan_personel.id_personel='$id_personel'");
			}else{
				$hsl=$this->db->query("SELECT * FROM personel,pelatihan_personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND pelatihan_personel.id_personel=personel.id_personel");	
			}
			return $hsl;
		}


		function hapus_pelatihan_personel($kode){
			$hsl=$this->db->query("DELETE FROM pelatihan_personel where id_pelatihan_personel=".$kode."");
			return $hsl;
		}

		public function add_pelatihan_personel($data){
			$this->db->insert("pelatihan_personel", $data);
			return true;
		}

		public function get_pelatihan_personel_by_id($id){
			$query = $this->db->get_where("pelatihan_personel", array("id_pelatihan_personel" => $id));
			return $result = $query->row_array();
		}

		public function edit_pelatihan_personel($data, $id){
			$this->db->where("id_pelatihan_personel", $id);
			$this->db->update("pelatihan_personel", $data);
			return true;
		}

}	
			