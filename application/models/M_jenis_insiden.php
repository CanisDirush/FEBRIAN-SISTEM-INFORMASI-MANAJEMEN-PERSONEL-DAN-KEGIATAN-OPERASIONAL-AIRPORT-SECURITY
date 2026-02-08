
<?php
class M_jenis_insiden extends CI_Model{

		function get_all_jenis_insiden(){
			$hsl=$this->db->query("SELECT * FROM jenis_insiden");
			return $hsl;
		}


		function hapus_jenis_insiden($kode){
			$hsl=$this->db->query("DELETE FROM jenis_insiden where id_jenis_insiden=".$kode."");
			return $hsl;
		}

		public function add_jenis_insiden($data){
			$this->db->insert("jenis_insiden", $data);
			return true;
		}

		public function get_jenis_insiden_by_id($id){
			$query = $this->db->get_where("jenis_insiden", array("id_jenis_insiden" => $id));
			return $result = $query->row_array();
		}

		public function edit_jenis_insiden($data, $id){
			$this->db->where("id_jenis_insiden", $id);
			$this->db->update("jenis_insiden", $data);
			return true;
		}

}	
			