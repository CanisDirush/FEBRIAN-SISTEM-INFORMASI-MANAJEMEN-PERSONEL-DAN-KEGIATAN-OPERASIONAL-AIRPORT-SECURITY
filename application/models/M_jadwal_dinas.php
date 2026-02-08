
<?php
class M_jadwal_dinas extends CI_Model{

		function get_all_jadwal_dinas(){
			if ($this->session->userdata('level')=="Personel") {
				$id_personel=$this->session->userdata('id_pengguna2');
				$hsl=$this->db->query("SELECT * FROM personel,jadwal_dinas,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND jadwal_dinas.id_personel=personel.id_personel AND jadwal_dinas.id_personel='$id_personel'");
			}else{
				$hsl=$this->db->query("SELECT * FROM personel,jadwal_dinas,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan AND jadwal_dinas.id_personel=personel.id_personel");	
			}
			return $hsl;
		}


		function hapus_jadwal_dinas($kode){
			$hsl=$this->db->query("DELETE FROM jadwal_dinas where id_jadwal_dinas=".$kode."");
			return $hsl;
		}

		public function add_jadwal_dinas($data){
			$this->db->insert("jadwal_dinas", $data);
			return true;
		}

		public function get_jadwal_dinas_by_id($id){
			$query = $this->db->get_where("jadwal_dinas", array("id_jadwal_dinas" => $id));
			return $result = $query->row_array();
		}

		public function edit_jadwal_dinas($data, $id){
			$this->db->where("id_jadwal_dinas", $id);
			$this->db->update("jadwal_dinas", $data);
			return true;
		}

}	
			