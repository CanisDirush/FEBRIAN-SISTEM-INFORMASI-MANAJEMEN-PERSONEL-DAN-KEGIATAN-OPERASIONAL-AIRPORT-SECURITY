
<?php
class M_personel extends CI_Model{

		function get_all_personel(){
			$hsl=$this->db->query("SELECT * FROM personel,grup,jabatan WHERE personel.id_grup=grup.id_grup AND personel.id_jabatan=jabatan.id_jabatan");
			return $hsl;
		}


		function hapus_personel($kode){
			$hsl=$this->db->query("DELETE FROM personel where id_personel=".$kode."");
			return $hsl;
		}

		public function add_personel($data){
			$this->db->insert("personel", $data);
			return true;
		}

		public function get_personel_by_id($id){
			$query = $this->db->get_where("personel", array("id_personel" => $id));
			return $result = $query->row_array();
		}

		public function edit_personel($data, $id){
			$this->db->where("id_personel", $id);
			$this->db->update("personel", $data);
			return true;
		}

}	
			